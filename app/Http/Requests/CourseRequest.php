<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['active' => $this->boolean('active')]);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:300',
            'university_id' => 'required|exists:universities,id',
            'study_level_id' => 'nullable|exists:study_levels,id',
            'subject_id' => 'nullable|exists:subjects,id',
            'duration_months' => 'nullable|integer|min:1|max:120',
            'tuition_fee_gbp' => 'nullable|numeric|min:0|max:999999.99',
            'ielts_min' => 'nullable|numeric|min:0|max:9',
            'gpa_min' => 'nullable|numeric|min:0|max:4',
            'requirements' => 'nullable|string|max:5000',
            'description' => 'nullable|string|max:5000',
            'intakes' => 'nullable|array',
            'intakes.*' => 'integer|exists:intakes,id',
            'deadlines' => 'nullable|array',
            'deadlines.*' => 'nullable|date',
            'required_documents' => 'nullable|array',
            'required_documents.*' => 'integer|exists:document_types,id',
            'active' => 'sometimes|boolean',
        ];
    }
}
