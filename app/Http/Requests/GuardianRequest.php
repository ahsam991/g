<?php

namespace App\Http\Requests;

use App\Models\StudentGuardian;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuardianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manageExtras', $this->route('candidate'));
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_payer' => $this->boolean('is_payer'), 'may_contact' => $this->boolean('may_contact')]);
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:150'],
            'relationship' => ['required', Rule::in(array_keys(StudentGuardian::RELATIONSHIPS))],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:190'],
            'preferred_language' => ['nullable', 'string', 'max:40'],
            'is_payer' => ['boolean'],
            'may_contact' => ['boolean'],
        ];
    }
}
