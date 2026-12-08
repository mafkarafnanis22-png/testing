<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'         => 'sometimes|required|string|max:255',
            'isbn'          => [
                'nullable', 'string', 'max:20',
                Rule::unique('books', 'isbn')->ignore($this->route('book'))
            ],
            'category_id'   => 'sometimes|required|exists:categories,id',
            'author_id'     => 'sometimes|required|exists:authors,id',
            'stock'         => 'sometimes|required|integer|min:0',
            'year_published'=> 'nullable|integer|min:1000|max:' . (date('Y') + 1),
            'publisher'     => 'nullable|string|max:255',
            'description'   => 'nullable|string',
        ];
    }
}
