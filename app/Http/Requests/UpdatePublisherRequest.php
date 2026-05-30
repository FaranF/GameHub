<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePublisherRequest extends FormRequest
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
        $publisherId = $this->route('publisher')?->id ?? $this->route('publisher');

        return [
            'name' => ['sometimes', 'string', 'max:100', Rule::unique('publishers', 'name')->ignore($publisherId)],
            'slug' => ['sometimes', 'string', Rule::unique('publishers', 'slug')->ignore($publisherId)],
            'country' => ['sometimes', 'string', 'max:50'],
            'founding_year' => ['sometimes', 'nullable', 'integer', 'min:1800', 'max:'.date('Y')],
            'website_url' => ['sometimes', 'nullable', 'string'],
            'image_url' => ['sometimes', 'nullable', 'string', 'max:512'],
        ];
    }
}
