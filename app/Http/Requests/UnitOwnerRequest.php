<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UnitOwnerRequest extends FormRequest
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
        $logo_rule = (is_string($this->logo_path) || $this->logo_path == null) ? 'required' : 'file|mimes:png,jpg,jpeg|max:5120';
        return [
            'name' => [
                'required',
                Rule::unique('unit_owners', 'name')->ignore($this->unit_owner_id),
            ],
            'logo_path' => $logo_rule,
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
