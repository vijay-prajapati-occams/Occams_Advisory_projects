<?php

namespace App\Http\Requests\Admin\Sales;

use App\Enums\DiscountType;
use App\Models\Agency;
use App\Models\Lead;
use App\Models\Quotation;
use App\Services\Quotations\AgencyPackageOptions;
use App\Support\Money;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Create / update a draft quotation. The agency comes from the form on create (and must be one the
 * user may work with) and from the stored quotation on update – it can never be changed afterwards.
 * Totals are not accepted from the client at all: they are recalculated server-side.
 */
class SaveQuotationRequest extends FormRequest
{
    private ?Agency $agency = null;

    public function authorize(): bool
    {
        $agency = $this->agency();

        // Unknown agency on create: let validation report it, but still require the module permission.
        return $agency
            ? $this->user()->can('agency', [$agency, 'quotations.manage'])
            : $this->user()->can('quotations.manage');
    }

    /** The agency this quotation belongs to (null only while "agency_id" is missing/invalid on create). */
    public function agency(): ?Agency
    {
        if ($this->agency !== null) {
            return $this->agency;
        }

        $quotation = $this->route('quotation');

        if ($quotation instanceof Quotation) {
            return $this->agency = Agency::query()->withTrashed()->find($quotation->agency_id);
        }

        return $this->agency = is_numeric($this->input('agency_id')) ? Agency::query()->find((int) $this->input('agency_id')) : null;
    }

    protected function prepareForValidation(): void
    {
        $rows = fn (mixed $value): array => is_array($value) ? array_values(array_filter($value, 'is_array')) : [];
        $lines = fn (mixed $value): array => is_array($value)
            ? array_values(array_filter(array_map(fn ($line) => is_string($line) ? trim($line) : $line, $value), fn ($line) => $line !== '' && $line !== null))
            : [];

        $this->merge([
            // Blank repeater rows are dropped instead of failing validation.
            'hotels' => array_values(array_filter($rows($this->input('hotels')), fn (array $row) => filled($row['name'] ?? null) || filled($row['location'] ?? null) || filled($row['room_type'] ?? null))),
            'items' => array_values(array_filter($rows($this->input('items')), fn (array $row) => filled($row['description'] ?? null) || (float) ($row['unit_price'] ?? 0) > 0)),
            'activities' => $lines($this->input('activities')),
            'transfers' => $lines($this->input('transfers')),
            'children' => $this->input('children') ?? 0,
            'child_price' => $this->input('child_price') ?? 0,
            'tax_rate' => $this->input('tax_rate') ?? 0,
            'discount_type' => $this->input('discount_type') ?: DiscountType::None->value,
            'discount_value' => $this->input('discount_value') ?? 0,
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $money = ['numeric', 'min:0', 'max:9999999.99'];
        $creating = ! $this->route('quotation');

        return [
            'agency_id' => $creating ? ['required', 'integer'] : ['prohibited'],
            'lead_id' => ['nullable', 'integer'],
            'travel_package_id' => ['nullable', 'integer'],
            'customer_name' => ['required', 'string', 'min:2', 'max:160'],
            'customer_email' => ['nullable', 'email:rfc', 'max:190'],
            'customer_phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\-.\s]{5,40}$/'],
            'destination' => ['nullable', 'string', 'max:190'],
            'package_title' => ['nullable', 'string', 'max:190'],
            'travel_start' => ['nullable', 'date_format:Y-m-d'],
            'travel_end' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:travel_start'],
            'adults' => ['required', 'integer', 'min:1', 'max:500'],
            'children' => ['required', 'integer', 'min:0', 'max:500'],
            'adult_price' => ['required', ...$money],
            'child_price' => ['required', ...$money],
            'currency' => ['required', 'string', Rule::in(Money::CURRENCIES)],
            'hotels' => ['array', 'max:20'],
            'hotels.*.name' => ['required', 'string', 'max:190'],
            'hotels.*.location' => ['nullable', 'string', 'max:120'],
            'hotels.*.nights' => ['nullable', 'integer', 'min:0', 'max:365'],
            'hotels.*.room_type' => ['nullable', 'string', 'max:120'],
            'activities' => ['array', 'max:40'],
            'activities.*' => ['string', 'max:300'],
            'transfers' => ['array', 'max:20'],
            'transfers.*' => ['string', 'max:1000'],
            'items' => ['array', 'max:40'],
            'items.*.description' => ['required', 'string', 'max:300'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01', 'max:1000'],
            'items.*.unit_price' => ['required', ...$money],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'discount_type' => ['required', Rule::enum(DiscountType::class)],
            'discount_value' => ['required', 'numeric', 'min:0', $this->input('discount_type') === DiscountType::Percent->value ? 'max:100' : 'max:9999999999.99'],
            'valid_until' => ['nullable', 'date_format:Y-m-d'],
            'terms' => ['nullable', 'string', 'max:10000'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /** @return list<callable> */
    public function after(): array
    {
        return [function (Validator $validator): void {
            $agency = $this->agency();

            if ($agency === null) {
                $validator->errors()->add('agency_id', 'Choose the agency this quotation is for.');

                return;
            }

            /** @var Quotation|null $quotation */
            $quotation = $this->route('quotation');
            $packageId = $this->input('travel_package_id');

            // The package must be one THIS agency sells (an unchanged package on an existing draft is kept as is).
            if (filled($packageId) && is_numeric($packageId) && (int) $packageId !== (int) $quotation?->travel_package_id
                && ! app(AgencyPackageOptions::class)->sells($agency, (int) $packageId)) {
                $validator->errors()->add('travel_package_id', 'This package is not available for the selected agency.');
            }

            if (! $quotation && filled($this->input('lead_id')) && $this->lead() === null) {
                $validator->errors()->add('lead_id', 'This lead does not belong to the selected agency.');
            }
        }];
    }

    /** The lead a new quotation is linked to – always one of the same agency. */
    public function lead(): ?Lead
    {
        $agency = $this->agency();

        if ($agency === null || ! is_numeric($this->input('lead_id'))) {
            return null;
        }

        return Lead::query()->where('agency_id', $agency->getKey())->find((int) $this->input('lead_id'));
    }

    public function messages(): array
    {
        return [
            'customer_phone.regex' => 'Enter a valid phone number (digits, spaces, + ( ) - only).',
            'travel_end.after_or_equal' => 'The return date cannot be before the departure date.',
            'hotels.*.name.required' => 'Enter the hotel name or remove the row.',
            'items.*.description.required' => 'Describe the line item or remove the row.',
            'items.*.quantity.min' => 'Quantity must be greater than zero.',
            'agency_id.prohibited' => 'The agency of a quotation cannot be changed.',
        ];
    }

    public function attributes(): array
    {
        return [
            'hotels.*.name' => 'hotel name', 'hotels.*.nights' => 'nights', 'hotels.*.location' => 'location', 'hotels.*.room_type' => 'room type',
            'items.*.description' => 'description', 'items.*.quantity' => 'quantity', 'items.*.unit_price' => 'unit price',
            'activities.*' => 'activity', 'transfers.*' => 'transfer', 'travel_start' => 'departure date', 'travel_end' => 'return date',
            'tax_rate' => 'tax rate', 'valid_until' => 'validity date',
        ];
    }

    /**
     * Validated data, cleaned for storage (plain text only – no markup is ever stored).
     *
     * @return array<string, mixed>
     */
    public function payload(): array
    {
        $data = $this->validated();
        $text = fn (mixed $value): ?string => filled($value) ? trim(strip_tags((string) $value)) : null;

        foreach (['customer_name', 'customer_phone', 'destination', 'package_title', 'terms', 'notes'] as $key) {
            $data[$key] = $text($data[$key] ?? null);
        }

        $data['customer_email'] = filled($data['customer_email'] ?? null) ? mb_strtolower(trim((string) $data['customer_email'])) : null;
        $data['travel_package_id'] = filled($data['travel_package_id'] ?? null) ? (int) $data['travel_package_id'] : null;

        $data['hotels'] = array_map(fn (array $hotel) => [
            'name' => $text($hotel['name']),
            'location' => $text($hotel['location'] ?? null),
            'nights' => filled($hotel['nights'] ?? null) ? (int) $hotel['nights'] : null,
            'room_type' => $text($hotel['room_type'] ?? null),
        ], $data['hotels'] ?? []);

        $data['activities'] = array_values(array_filter(array_map($text, $data['activities'] ?? [])));
        $data['transfers'] = array_values(array_filter(array_map($text, $data['transfers'] ?? [])));

        $data['items'] = array_map(fn (array $item) => [
            'description' => $text($item['description']),
            'quantity' => (float) $item['quantity'],
            'unit_price' => (float) $item['unit_price'],
        ], $data['items'] ?? []);

        unset($data['agency_id'], $data['lead_id']);

        return $data;
    }
}
