<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateGameRequest extends FormRequest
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
        $gameId = $this->route('game')?->id ?? $this->route('game');

        return [
            'publisher_id' => ['sometimes', 'integer', 'exists:publishers,id'],
            'title' => ['sometimes', 'string', 'max:100'],
            'slug' => ['sometimes', 'string', Rule::unique('games', 'slug')->ignore($gameId)],
            'release_date' => ['sometimes', 'date'],
            'description' => ['sometimes', 'nullable', 'string'],
            'cover_image_url' => ['sometimes', 'nullable', 'string', 'max:512'],
            'steam_page_url' => ['sometimes', 'nullable', 'string'],
            'images' => ['sometimes', 'nullable', 'array'],
            'trailer_urls' => ['sometimes', 'nullable', 'array'],
        ];
    }
}
