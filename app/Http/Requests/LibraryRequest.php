<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LibraryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function rules(): array
    {
        // $book_rule = (is_string($this->book) || $this->book == null) ? '' : 'required|file|mimes:pdf|max:5120';
        return [
            'name' => [
                'required',
                Rule::unique('libraries', 'name')->ignore($this->library_id),
            ],
            'book' => 'required|file|mimes:pdf|max:5120',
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
