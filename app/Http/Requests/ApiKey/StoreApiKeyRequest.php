<?php

namespace App\Http\Requests\ApiKey;

use Illuminate\Foundation\Http\FormRequest;

class StoreApiKeyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'text_quota_limit' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'media_quota_limit' => ['nullable', 'integer', 'min:0', 'max:1000000'],
        ];
    }
}
