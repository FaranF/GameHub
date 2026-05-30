<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePlatformRequest extends FormRequest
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
        $platformId = $this->route('platform')?->id ?? $this->route('platform');

        return [
            'name' => ['sometimes', 'string', 'max:100', Rule::unique('platforms', 'name')->ignore($platformId)],
        ];
    }
}
