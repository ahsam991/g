<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AvatarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        // mimetypes checks the real file content, so a script renamed to .jpg is refused.
        return ['avatar' => ['required', 'file', 'max:3072', 'mimetypes:image/jpeg,image/png,image/webp']];
    }

    public function messages(): array
    {
        return ['avatar.mimetypes' => 'Upload a JPG, PNG or WebP picture.', 'avatar.max' => 'The picture must be 3 MB or smaller.'];
    }
}
