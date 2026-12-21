<?php

use App\Enums\DiscountType;
use App\Services\Quotations\QuotationCalculator;

/*
| The calculator is pure (no database, no framework): these tests run without booting Laravel.
*/

function quote(array $input): App\Services\Quotations\QuotationTotals
{
    return (new QuotationCalculator)->calculate($input);
}

it('adds adults, children and line items into the subtotal', function () {
    $totals = quote([
        'adults' => 2, 'adult_price' => 1250.50,
        'children' => 1, 'child_price' => 600,
        'items' => [
            ['description' => 'Desert safari', 'quantity' => 3, 'unit_price' => 85],
            ['description' => 'Airport lounge', 'quantity' => 1.5, 'unit_price' => 40.10],
        ],
    ]);

    expect($totals->adultsTotal)->toBe(2501.0)
        ->and($totals->childrenTotal)->toBe(600.0)
        ->and($totals->items[0]['total'])->toBe(255.0)
        ->and($totals->items[1]['total'])->toBe(60.15)
        ->and($totals->itemsTotal)->toBe(315.15)
        ->and($totals->subtotal)->toBe(3416.15)
        ->and($totals->discountAmount)->toBe(0.0)
        ->and($totals->taxAmount)->toBe(0.0)
        ->and($totals->total)->toBe(3416.15);
});

it('applies a percentage discount to the subtotal and taxes the discounted amount', function () {
    $totals = quote([
        'adults' => 2, 'adult_price' => 1000, 'children' => 2, 'child_price' => 500,
        'items' => [['description' => 'Visa', 'quantity' => 4, 'unit_price' => 50]],
        'discount_type' => 'percent', 'discount_value' => 10,
        'tax_rate' => 5,
    ]);

    expect($totals->subtotal)->toBe(3200.0)
        ->and($totals->discountAmount)->toBe(320.0)
        ->and($totals->taxableAmount)->toBe(2880.0)
        ->and($totals->taxAmount)->toBe(144.0)
        ->and($totals->total)->toBe(3024.0);
});

it('applies a fixed discount', function () {
    $totals = quote([
        'adults' => 1, 'adult_price' => 999.99,
        'discount_type' => DiscountType::Fixed, 'discount_value' => 99.99,
        'tax_rate' => 7.5,
    ]);

    expect($totals->subtotal)->toBe(999.99)
        ->and($totals->discountAmount)->toBe(99.99)
        ->and($totals->taxableAmount)->toBe(900.0)
        ->and($totals->taxAmount)->toBe(67.5)
        ->and($totals->total)->toBe(967.5);
});

it('never discounts more than the subtotal', function () {
    $fixed = quote(['adults' => 1, 'adult_price' => 200, 'discount_type' => 'fixed', 'discount_value' => 5000, 'tax_rate' => 10]);

    expect($fixed->discountAmount)->toBe(200.0)
        ->and($fixed->taxableAmount)->toBe(0.0)
        ->and($fixed->taxAmount)->toBe(0.0)
        ->and($fixed->total)->toBe(0.0);

    $percent = quote(['adults' => 1, 'adult_price' => 200, 'discount_type' => 'percent', 'discount_value' => 250]);

    expect($percent->discountValue)->toBe(100.0)
        ->and($percent->discountAmount)->toBe(200.0)
        ->and($percent->total)->toBe(0.0);
});

it('ignores the discount value when the type is "none"', function () {
    $totals = quote(['adults' => 2, 'adult_price' => 100, 'discount_type' => 'none', 'discount_value' => 50]);

    expect($totals->discountAmount)->toBe(0.0)
        ->and($totals->discountValue)->toBe(0.0)
        ->and($totals->total)->toBe(200.0);
});

it('rounds every amount half-up to 2 decimals', function () {
    // 3 × 33.335 → unit price rounds to 33.34; 0.333 qty → 0.33
    $totals = quote([
        'adults' => 3, 'adult_price' => 33.335,
        'items' => [['description' => 'Fee', 'quantity' => 0.333, 'unit_price' => 10.05]],
        'discount_type' => 'percent', 'discount_value' => 12.5,
        'tax_rate' => 8.25,
    ]);

    expect($totals->adultPrice)->toBe(33.34)
        ->and($totals->adultsTotal)->toBe(100.02)
        ->and($totals->items[0]['quantity'])->toBe(0.33)
        ->and($totals->items[0]['total'])->toBe(3.32)          // 0.33 × 10.05 = 3.3165
        ->and($totals->subtotal)->toBe(103.34)
        ->and($totals->discountAmount)->toBe(12.92)            // 12.9175
        ->and($totals->taxableAmount)->toBe(90.42)
        ->and($totals->taxAmount)->toBe(7.46)                  // 7.45965
        ->and($totals->total)->toBe(97.88);
});

it('stays exact where floating point arithmetic would drift', function () {
    // 0.1 + 0.2 style traps: 3 × 0.1 and 19.99 × 3
    $totals = quote([
        'adults' => 3, 'adult_price' => 0.1,
        'children' => 3, 'child_price' => 19.99,
        'tax_rate' => 17.5,
    ]);

    expect($totals->adultsTotal)->toBe(0.3)
        ->and($totals->childrenTotal)->toBe(59.97)
        ->and($totals->subtotal)->toBe(60.27)
        ->and($totals->taxAmount)->toBe(10.55)                 // 10.54725
        ->and($totals->total)->toBe(70.82);
});

it('treats missing, negative and non-numeric input as zero', function () {
    $totals = quote([
        'adults' => -2, 'adult_price' => 'abc', 'children' => null, 'child_price' => -50,
        'items' => [['description' => 'Broken', 'quantity' => -1, 'unit_price' => 20]],
        'tax_rate' => -5, 'discount_type' => 'bogus', 'discount_value' => -10,
    ]);

    expect($totals->subtotal)->toBe(0.0)
        ->and($totals->discountType)->toBe('none')
        ->and($totals->total)->toBe(0.0);

    expect(quote([])->total)->toBe(0.0);
});

it('caps the tax rate at 100% and exposes the full breakdown', function () {
    $totals = quote(['adults' => 1, 'adult_price' => 100, 'tax_rate' => 250]);

    expect($totals->taxRate)->toBe(100.0)->and($totals->total)->toBe(200.0);

    expect($totals->toArray())->toHaveKeys([
        'adults', 'children', 'adult_price', 'child_price', 'adults_total', 'children_total', 'items', 'items_total',
        'subtotal', 'discount_type', 'discount_value', 'discount_amount', 'taxable_amount', 'tax_rate', 'tax_amount', 'total',
    ]);
});

it('keeps total = subtotal − discount + tax for many combinations', function (int $adults, float $price, string $type, float $value, float $tax) {
    $totals = quote(['adults' => $adults, 'adult_price' => $price, 'discount_type' => $type, 'discount_value' => $value, 'tax_rate' => $tax]);

    $cents = fn (float $amount) => (int) round($amount * 100);

    expect($cents($totals->total))->toBe($cents($totals->subtotal) - $cents($totals->discountAmount) + $cents($totals->taxAmount))
        ->and($totals->discountAmount)->toBeLessThanOrEqual($totals->subtotal)
        ->and($totals->total)->toBeGreaterThanOrEqual(0.0);
})->with([
    [1, 1899.0, 'none', 0.0, 0.0],
    [2, 749.5, 'percent', 15.0, 5.0],
    [5, 1234.56, 'fixed', 1000.0, 18.0],
    [7, 0.07, 'percent', 33.33, 19.6],
    [3, 4999.99, 'fixed', 99999.0, 12.0],
]);
