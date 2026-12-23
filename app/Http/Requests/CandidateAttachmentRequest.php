<?php

namespace App\Http\Requests;

use App\Models\CandidateAttachment;
use Illuminate\Foundation\Http\FormRequest;

class CandidateAttachmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manageExtras', $this->route('candidate'));
    }

    public function rules(): array
    {
        return [
            'file' => [
                'required',
                'file',
                'max:'.CandidateAttachment::MAX_KILOBYTES,
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (in_array(strtolower($value->getClientOriginalExtension()), CandidateAttachment::BLOCKED_EXTENSIONS, true)) {
                        $fail('This file type cannot be uploaded. Convert it to PDF, an image or a document format.');
                    }
                },
            ],
            'label' => ['nullable', 'string', 'max:120'],
        ];
    }
}
