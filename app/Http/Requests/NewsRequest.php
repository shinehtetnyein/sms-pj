<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NewsRequest extends FormRequest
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
        $photo_rule = (is_string($this->image) || $this->image == null) ? '' : 'file|mimes:png,jpg,jpeg|max:5120';
        return [
            'from_date' => ['required', 'date', 'before_or_equal:to_date'],
            'to_date' => ['required', 'date', 'after_or_equal:from_date'],
            'time' => 'required',
            'location' => 'required',
            'title' => 'required',
            'description' => 'required',
            'image' => $photo_rule,
        ];
    }

    public function messages(): array
    {
        return [
            '*.required' => 'Required',
            'from_date.before_or_equal' => 'Start date must be before',
            'to_date.after_or_equal' => 'End date must be after',
        ];
    }
}
