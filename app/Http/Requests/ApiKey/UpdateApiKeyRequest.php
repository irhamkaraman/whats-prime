<?php

namespace App\Http\Requests\ApiKey;

use Illuminate\Foundation\Http\FormRequest;

class UpdateApiKeyRequest extends FormRequest
{
    public function authorize(): bool
    {
        $apiKey = $this->route('apiKey');

        return $this->user() !== null && $apiKey !== null && $this->user()->can('update', $apiKey);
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
            'is_active' => ['required', 'boolean'],
        ];
    }
}
