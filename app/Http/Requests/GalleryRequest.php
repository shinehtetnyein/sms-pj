<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GalleryRequest extends FormRequest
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
        $photo_rule = (is_string($this->image_path) || $this->image_path == null) ? '' : 'file|mimes:png,jpg,jpeg|max:5120';
        return [
            'image_type_id' => 'required',
            'image_path' => $photo_rule,
        ];
    }

    public function messages(): array
    {
        return [
            '*.required' => 'Required',
        ];
    }
}
