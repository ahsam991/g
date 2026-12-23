<?php

namespace App\Http\Requests;

use App\Models\ContactLog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manageExtras', $this->route('candidate'));
    }

    public function rules(): array
    {
        return [
            'channel' => ['required', Rule::in(array_keys(ContactLog::CHANNELS))],
            'direction' => ['required', Rule::in(['in', 'out'])],
            'summary' => ['required', 'string', 'max:1000'],
            'occurred_at' => ['required', 'date', 'before_or_equal:now'],
        ];
    }
}
