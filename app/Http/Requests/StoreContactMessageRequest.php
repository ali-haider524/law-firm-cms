<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120', 'regex:/^[\pL\pN\s\.\-\'’&]+$/u'],
            'email' => ['nullable', 'required_without:phone', 'email:rfc', 'max:160'],
            'phone' => ['nullable', 'required_without:email', 'string', 'max:60', 'regex:/^[0-9+()\-\s]{7,60}$/'],
            'service_interest' => [
                'nullable',
                'string',
                'max:160',
                Rule::exists('services', 'title')->where('status', 'published'),
            ],
            'subject' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'privacy_consent' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.regex' => 'Please enter a valid name using letters, numbers, spaces, dots or dashes.',
            'phone.regex' => 'Please enter a valid phone or WhatsApp number.',
            'service_interest.exists' => 'Please select a valid published service from the list.',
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
            'message' => $this->cleanMessage($this->input('message')),
        ]);
    }

    private function cleanLine(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $cleaned = Str::squish(strip_tags((string) $value));
        $cleaned = str_replace(["\0", "\r", "\n"], '', $cleaned);

        return $cleaned === '' ? null : $cleaned;
    }

    private function cleanMessage(mixed $value): string
    {
        $cleaned = trim(strip_tags((string) $value));
        $cleaned = str_replace("\0", '', $cleaned);

        return preg_replace('/[ \t]+/', ' ', $cleaned) ?: '';
    }
}
