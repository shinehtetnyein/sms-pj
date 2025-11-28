<?php

namespace App\Http\Requests;

use App\Models\Homework;
use App\Models\HomeworkSubmission;
use Illuminate\Foundation\Http\FormRequest;

class HomeworkSubmissionRequest extends FormRequest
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
        $attachment_rule = (is_string($this->attachment) || $this->attachment == null) ? '' : 'required|file|mimes:pdf|max:5120';

        return [
            'homework_id' => [
                'required',
                function ($attribute, $value, $fail) {
                    $userId = $this->input('user_id');

                    $exists = HomeworkSubmission::where('homework_id', $value)
                        ->where('user_id', $userId)
                        ->exists();

                    if ($exists && $this->state == 'create') {
                        $fail('You have already submitted this.');
                    }

                    $homework = Homework::find($value);

                    if ($homework && now()->gt($homework->due_date)) {
                        $fail('Over due date.');
                    }
                }
            ],
            'user_id' => 'required',
            'attachment' => $attachment_rule,
            'description' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            '*.required' => 'Required',
        ];
    }
}
