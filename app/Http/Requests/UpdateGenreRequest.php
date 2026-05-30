<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateGenreRequest extends FormRequest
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
        $genreId = $this->route('genre')?->id ?? $this->route('genre');

        return [
            'name' => ['sometimes', 'string', 'max:100', Rule::unique('genres', 'name')->ignore($genreId)],
            'slug' => ['sometimes', 'string', Rule::unique('genres', 'slug')->ignore($genreId)],
        ];
    }
}
