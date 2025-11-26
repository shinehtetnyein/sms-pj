<?php

namespace App\Http\Requests;

use App\Models\Course;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [
            'grade_id' => 'required|exists:grades,id',
            'subjects' => [
                'required', 'array',
                function ($attribute, $value, $fail) {
                    $gradeId = $this->input('grade_id');
                    $exists = Course::where('grade_id', $gradeId)
                        ->whereIn('subject_id', $value)
                        ->exists();
                    if ($exists && $this->state == 'create') {
                        $fail('Already Taken!');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            '*.required' => 'Required',
            '*.unique' => 'Already Taken',
        ];
    }
}
