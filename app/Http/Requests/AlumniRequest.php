<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AlumniRequest extends FormRequest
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
        $photo_rule = (is_string($this->photo) || $this->photo == null) ? '' : 'file|mimes:png,jpg,jpeg|max:5120';
        return [
            'student_name' => 'required',
            'position' => 'nullable',
            'description' => 'required',
            'year' => 'required',
            'major_id' => 'required',
            'photo' => $photo_rule,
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
