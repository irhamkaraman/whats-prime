<?php

namespace App\Http\Requests\Device;

use App\Services\WebhookSecurityService;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class UpdateDeviceWebhookRequest extends FormRequest
{
    public function authorize(): bool
    {
        $device = $this->route('device');

        return $this->user() !== null && $device !== null && $this->user()->can('update', $device);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(WebhookSecurityService $webhookSecurity): array
    {
        return [
            'webhook_url' => [
                'nullable',
                'string',
                'max:500',
                'url:http,https',
                static function (string $attribute, mixed $value, Closure $fail) use ($webhookSecurity): void {
                    if (is_string($value) && trim($value) !== '' && ! $webhookSecurity->isSafeClientWebhookUrl(trim($value))) {
                        $fail('The webhook URL must point to a valid public HTTP(S) host.');
                    }
                },
            ],
            'rotate_secret' => ['sometimes', 'boolean'],
        ];
    }
}
