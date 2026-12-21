<?php

namespace App\Http\Requests\Site;

use App\Enums\InquiryType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // public form – protected by CSRF, a honeypot, content checks and rate limiting
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'type' => ['nullable', Rule::enum(InquiryType::class)],
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required_without:phone', 'nullable', 'email:rfc', 'max:190'],
            'phone' => ['required_without:email', 'nullable', 'string', 'max:40', 'regex:/^[0-9+()\-.\s]{6,40}$/'],
            'whatsapp' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\-.\s]{6,40}$/'],
            'destination' => ['nullable', 'string', 'max:120'],
            'travel_date' => ['nullable', 'date', 'after_or_equal:today', 'before:+3 years'],
            'adults' => ['nullable', 'integer', 'min:1', 'max:99'],
            'children' => ['nullable', 'integer', 'min:0', 'max:99'],
            'budget' => ['nullable', 'string', 'max:120'],
            'package' => ['nullable', 'string', 'max:160', 'regex:/^[a-z0-9-]+$/'],   // package slug
            'message' => ['nullable', 'string', 'max:3000'],
            'source_url' => ['nullable', 'string', 'max:1000'],
            // Honeypot: real visitors never see or fill this field.
            'company_website' => ['nullable', 'prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required_without' => 'Please give us an email address or a phone number so we can reply.',
            'phone.required_without' => 'Please give us an email address or a phone number so we can reply.',
            'phone.regex' => 'Please enter a valid phone number.',
            'whatsapp.regex' => 'Please enter a valid WhatsApp number.',
            'travel_date.after_or_equal' => 'The travel date cannot be in the past.',
            'company_website.prohibited' => 'Your message could not be sent.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                // Link-stuffed messages are overwhelmingly spam.
                if (preg_match_all('#https?://|www\.#i', (string) $this->input('message')) > 2) {
                    $validator->errors()->add('message', 'Please remove the links from your message and try again.');
                }
            },
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(array_map(
            fn ($value) => is_string($value) ? trim(strip_tags($value)) : $value,
            $this->only(['name', 'email', 'phone', 'whatsapp', 'destination', 'budget', 'message']),
        ));
    }
}
