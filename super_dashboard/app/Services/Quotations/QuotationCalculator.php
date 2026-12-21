<?php

namespace App\Services\Quotations;

use App\Enums\DiscountType;

/**
 * The authoritative price calculation of a quotation. Pure: no database, no clock, no I/O.
 *
 *   subtotal = adults × adult price + children × child price + Σ line items
 *   discount = percent of the subtotal, or a fixed amount – never more than the subtotal
 *   tax      = tax rate × (subtotal − discount)
 *   total    = subtotal − discount + tax
 *
 * All arithmetic runs on integer minor units (cents), so results are exact and every
 * amount is rounded half-up to 2 decimals exactly once.
 */
final class QuotationCalculator
{
    /**
     * @param  array{
     *     adults?: int|string|null, children?: int|string|null,
     *     adult_price?: float|int|string|null, child_price?: float|int|string|null,
     *     items?: iterable<array{description?: ?string, quantity?: float|int|string|null, unit_price?: float|int|string|null}>|null,
     *     tax_rate?: float|int|string|null,
     *     discount_type?: DiscountType|string|null, discount_value?: float|int|string|null,
     * }  $input
     */
    public function calculate(array $input): QuotationTotals
    {
        $adults = max(0, (int) ($input['adults'] ?? 0));
        $children = max(0, (int) ($input['children'] ?? 0));
        $adultPrice = self::toMinor($input['adult_price'] ?? 0);
        $childPrice = self::toMinor($input['child_price'] ?? 0);

        $adultsTotal = $adults * $adultPrice;
        $childrenTotal = $children * $childPrice;

        $items = [];
        $itemsTotal = 0;

        foreach ($input['items'] ?? [] as $item) {
            $quantity = self::toMinor($item['quantity'] ?? 1);   // hundredths of a unit
            $unitPrice = self::toMinor($item['unit_price'] ?? 0);
            $line = self::divideRounded($quantity * $unitPrice, 100);

            $itemsTotal += $line;
            $items[] = [
                'description' => trim((string) ($item['description'] ?? '')),
                'quantity' => $quantity / 100.0,
                'unit_price' => $unitPrice / 100.0,
                'total' => $line / 100.0,
            ];
        }

        $subtotal = $adultsTotal + $childrenTotal + $itemsTotal;

        $discountType = $input['discount_type'] ?? DiscountType::None;
        $discountType = $discountType instanceof DiscountType
            ? $discountType
            : (DiscountType::tryFrom((string) $discountType) ?? DiscountType::None);

        $discountValue = self::toMinor($input['discount_value'] ?? 0);

        $discount = match ($discountType) {
            DiscountType::Percent => self::divideRounded($subtotal * min($discountValue, 100_00), 100_00),
            DiscountType::Fixed => $discountValue,
            DiscountType::None => 0,
        };
        $discount = min($discount, $subtotal);

        if ($discountType === DiscountType::None) {
            $discountValue = 0;
        } elseif ($discountType === DiscountType::Percent) {
            $discountValue = min($discountValue, 100_00);
        }

        $taxable = $subtotal - $discount;
        $taxRate = min(self::toMinor($input['tax_rate'] ?? 0), 100_00);    // hundredths of a percent
        $tax = self::divideRounded($taxable * $taxRate, 100_00);

        return new QuotationTotals(
            adults: $adults,
            children: $children,
            adultPrice: $adultPrice / 100.0,
            childPrice: $childPrice / 100.0,
            adultsTotal: $adultsTotal / 100.0,
            childrenTotal: $childrenTotal / 100.0,
            items: $items,
            itemsTotal: $itemsTotal / 100.0,
            subtotal: $subtotal / 100.0,
            discountType: $discountType->value,
            discountValue: $discountValue / 100.0,
            discountAmount: $discount / 100.0,
            taxableAmount: $taxable / 100.0,
            taxRate: $taxRate / 100.0,
            taxAmount: $tax / 100.0,
            total: ($taxable + $tax) / 100.0,
        );
    }

    /** A decimal amount as non-negative integer hundredths (12.345 → 1235). */
    private static function toMinor(float|int|string|null $value): int
    {
        if ($value === null || $value === '' || ! is_numeric($value)) {
            return 0;
        }

        return max(0, (int) round(((float) $value) * 100));
    }

    /** Integer division rounded half-up (both operands non-negative). */
    private static function divideRounded(int $numerator, int $denominator): int
    {
        return intdiv($numerator * 2 + $denominator, $denominator * 2);
    }
}
