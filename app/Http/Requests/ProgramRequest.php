<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProgramRequest extends FormRequest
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
            'unit_no' => 'required|integer',
            'unit_title' => 'required',
            'unit_code' => 'required',
            'credit' => 'required|integer',
            'level' => 'required|integer',
            'description' => 'required',
            'class_type_id' => 'required',
            'unit_owner_id' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            '*.required' => 'Required',
        ];
    }
}
