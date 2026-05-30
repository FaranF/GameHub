<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreGameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'publisher_id' => ['required', 'integer', 'exists:publishers,id'],
            'title' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'unique:games,slug'],
            'release_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
            'cover_image_url' => ['nullable', 'string', 'max:512'],
            'steam_page_url' => ['nullable', 'string'],
            'images' => ['nullable', 'array'],
            'trailer_urls' => ['nullable', 'array'],
        ];
    }
}
