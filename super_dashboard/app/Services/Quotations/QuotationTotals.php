<?php

namespace App\Services\Quotations;

/**
 * The result of pricing one quotation. Every amount is already rounded to 2 decimals.
 */
final readonly class QuotationTotals
{
    /**
     * @param  list<array{description: string, quantity: float, unit_price: float, total: float}>  $items
     */
    public function __construct(
        public int $adults,
        public int $children,
        public float $adultPrice,
        public float $childPrice,
        public float $adultsTotal,
        public float $childrenTotal,
        public array $items,
        public float $itemsTotal,
        public float $subtotal,
        public string $discountType,
        public float $discountValue,
        public float $discountAmount,
        public float $taxableAmount,
        public float $taxRate,
        public float $taxAmount,
        public float $total,
    ) {}

    /**
     * The breakdown stored in the quotation snapshot.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'adults' => $this->adults,
            'children' => $this->children,
            'adult_price' => $this->adultPrice,
            'child_price' => $this->childPrice,
            'adults_total' => $this->adultsTotal,
            'children_total' => $this->childrenTotal,
            'items' => $this->items,
            'items_total' => $this->itemsTotal,
            'subtotal' => $this->subtotal,
            'discount_type' => $this->discountType,
            'discount_value' => $this->discountValue,
            'discount_amount' => $this->discountAmount,
            'taxable_amount' => $this->taxableAmount,
            'tax_rate' => $this->taxRate,
            'tax_amount' => $this->taxAmount,
            'total' => $this->total,
        ];
    }
}
