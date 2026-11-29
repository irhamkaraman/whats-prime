<?php

namespace App\Http\Requests\Message;

use Illuminate\Foundation\Http\FormRequest;

class SendTextMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null || $this->attributes->get('api_user') !== null;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'device_id' => ['nullable', 'string', 'max:32'],
            'api_key_id' => ['nullable', 'string', 'max:32'],
            'to' => ['required', 'string', 'min:6', 'max:64'],
            'text' => ['required', 'string', 'min:1', 'max:4096'],
            'reply_to' => ['nullable', 'string', 'max:128'],
        ];
    }
}
