<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePublisherRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:100', 'unique:publishers,name'],
            'slug' => ['required', 'string', 'unique:publishers,slug'],
            'country' => ['required', 'string', 'max:50'],
            'founding_year' => ['nullable', 'integer', 'min:1800', 'max:'.date('Y')],
            'website_url' => ['nullable', 'string'],
            'image_url' => ['nullable', 'string', 'max:512'],
        ];
    }
}
