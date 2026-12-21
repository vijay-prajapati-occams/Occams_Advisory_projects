/**
 * Live quotation totals for the form. Mirrors App\Services\Quotations\QuotationCalculator (integer
 * cents, half-up rounding) so what the user sees while typing matches what the server stores –
 * but the server calculation is the authoritative one.
 */
export interface QuoteInput {
    adults: number | string | null;
    children: number | string | null;
    adult_price: number | string | null;
    child_price: number | string | null;
    items: Array<{ quantity: number | string | null; unit_price: number | string | null }>;
    tax_rate: number | string | null;
    discount_type: string;
    discount_value: number | string | null;
}

export interface QuoteTotals {
    adultsTotal: number;
    childrenTotal: number;
    itemTotals: number[];
    itemsTotal: number;
    subtotal: number;
    discountAmount: number;
    taxableAmount: number;
    taxAmount: number;
    total: number;
}

const toMinor = (value: number | string | null | undefined): number => {
    const number = Number(value);
    return Number.isFinite(number) && number > 0 ? Math.round(number * 100) : 0;
};

const toCount = (value: number | string | null | undefined): number => {
    const number = Math.trunc(Number(value));
    return Number.isFinite(number) && number > 0 ? number : 0;
};

const divideRounded = (numerator: number, denominator: number): number => Math.floor((numerator * 2 + denominator) / (denominator * 2));

export function calculateQuote(input: QuoteInput): QuoteTotals {
    const adultsTotal = toCount(input.adults) * toMinor(input.adult_price);
    const childrenTotal = toCount(input.children) * toMinor(input.child_price);
    const itemTotals = input.items.map((item) => divideRounded(toMinor(item.quantity ?? 1) * toMinor(item.unit_price), 100));
    const itemsTotal = itemTotals.reduce((sum, line) => sum + line, 0);
    const subtotal = adultsTotal + childrenTotal + itemsTotal;

    const value = toMinor(input.discount_value);
    let discount = 0;
    if (input.discount_type === 'percent') discount = divideRounded(subtotal * Math.min(value, 10000), 10000);
    if (input.discount_type === 'fixed') discount = value;
    discount = Math.min(discount, subtotal);

    const taxable = subtotal - discount;
    const tax = divideRounded(taxable * Math.min(toMinor(input.tax_rate), 10000), 10000);

    return {
        adultsTotal: adultsTotal / 100,
        childrenTotal: childrenTotal / 100,
        itemTotals: itemTotals.map((line) => line / 100),
        itemsTotal: itemsTotal / 100,
        subtotal: subtotal / 100,
        discountAmount: discount / 100,
        taxableAmount: taxable / 100,
        taxAmount: tax / 100,
        total: (taxable + tax) / 100,
    };
}

/** "USD 1,234.00" – always two decimals, the same format the PDF uses. */
export function quoteMoney(amount: number | string | null | undefined, currency: string): string {
    const value = Number(amount ?? 0);
    return `${currency} ${(Number.isFinite(value) ? value : 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
}
