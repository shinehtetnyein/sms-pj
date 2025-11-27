<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExamResultRequest extends FormRequest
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
    public function rules(): array
    {
        return [
            'grade_id' => 'required',
            'user_id' => [
                'required',
                // each student can only have one exam per month/year
                Rule::unique('exam_results')
                    ->where('exam_month', $this->exam_month)
                    ->where('exam_year', $this->exam_year)
                    ->ignore($this->exam_result_id)
            ],
            'exam_month' => 'required|integer|min:1|max:12',
            'exam_year' => 'required|integer|min:2000|max:2100',
            'total_marks' => 'required|integer|min:0',

            // validate subject marks array
            'subject_marks' => 'required|array|min:1',
            'subject_marks.*.course_id' => 'required|integer|exists:courses,id',
            'subject_marks.*.mark' => 'required|integer|min:0|max:100',
            'remark' => 'nullable',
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
