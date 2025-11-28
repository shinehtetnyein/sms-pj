<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TimetableRequest extends FormRequest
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
            'grade_id' => 'required|exists:grades,id',
            'room' => 'required|in:A,B',
            'slots' => 'required|array|min:1',
            'slots.*.weekday' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday',
            'slots.*.start_time' => 'required',
            'slots.*.end_time' => 'required|after:start_time',
            'slots.*.course_id' => 'required|exists:courses,id',
            'slots.*.user_id' => 'required|exists:users,id',
        ];
    }
}
