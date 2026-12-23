<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $candidate = $this->route('candidate') ?? $this->user()->candidate;

        return $candidate !== null && $this->user()->can('message', $candidate);
    }

    public function rules(): array
    {
        $candidate = $this->route('candidate') ?? $this->user()->candidate;

        return [
            'body' => ['required', 'string', 'max:5000'],
            'is_internal' => ['sometimes', 'boolean'],
            'application_id' => ['nullable', 'integer', Rule::exists('applications', 'id')->where('candidate_id', $candidate?->id)],
        ];
    }
}
