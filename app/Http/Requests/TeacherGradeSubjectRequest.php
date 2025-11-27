<?php

namespace App\Http\Requests;

use App\Models\TeacherGradeSubject;
use Illuminate\Foundation\Http\FormRequest;

class TeacherGradeSubjectRequest extends FormRequest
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
            'user_id' => 'required|exists:users,id',
            'courses' => [
                'required', 'array',
                function ($attribute, $value, $fail) {
                    $userId = $this->input('user_id');
                    $exists = TeacherGradeSubject::where('user_id', $userId)
                        ->whereIn('course_id', $value)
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
