<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'required_without:phone', 'email:rfc,dns', 'max:160'],
            'phone' => ['nullable', 'required_without:email', 'string', 'max:60'],
            'service_interest' => ['nullable', 'string', 'max:160'],
            'subject' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'privacy_consent' => ['accepted'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => $this->cleanLine($this->input('name')),
            'email' => $this->cleanLine($this->input('email')),
            'phone' => $this->cleanLine($this->input('phone')),
            'service_interest' => $this->cleanLine($this->input('service_interest')),
            'subject' => $this->cleanLine($this->input('subject')),
            'message' => trim(strip_tags((string) $this->input('message'))),
        ]);
    }

    private function cleanLine(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $cleaned = Str::squish(strip_tags((string) $value));

        return $cleaned === '' ? null : $cleaned;
    }
}
