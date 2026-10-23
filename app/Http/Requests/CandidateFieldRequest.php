<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CandidateFieldRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manageExtras', $this->route('candidate'));
    }

    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:120'],
            'value' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
