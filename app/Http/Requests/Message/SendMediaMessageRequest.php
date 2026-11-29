<?php

namespace App\Http\Requests\Message;

use App\Services\WebhookSecurityService;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class SendMediaMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null || $this->attributes->get('api_user') !== null;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(WebhookSecurityService $webhookSecurity): array
    {
        return [
            'device_id' => ['nullable', 'string', 'max:32'],
            'api_key_id' => ['nullable', 'string', 'max:32'],
            'to' => ['required', 'string', 'min:6', 'max:64'],
            'type' => ['required', 'string', 'in:image,document'],
            'media_url' => [
                'required_without:file',
                'nullable',
                'string',
                'url:http,https',
                'max:1000',
                static function (string $attribute, mixed $value, Closure $fail) use ($webhookSecurity): void {
                    if (is_string($value) && trim($value) !== '' && ! $webhookSecurity->isSafeClientWebhookUrl(trim($value))) {
                        $fail('The media URL must point to a valid public HTTP(S) host.');
                    }
                },
            ],
            'file' => [
                'required_without:media_url',
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,txt,csv',
                'max:10240',
            ],
            'caption' => ['nullable', 'string', 'max:1024'],
            'filename' => ['nullable', 'string', 'max:255'],
            'reply_to' => ['nullable', 'string', 'max:128'],
        ];
    }
}
