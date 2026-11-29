<?php

namespace App\Http\Requests\AutoReply;

use App\Enums\AutoReplyMatchType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAutoReplyRuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'device_id' => ['required', 'string', 'max:32'],
            'keyword' => ['required', 'string', 'min:1', 'max:100'],
            'match_type' => ['required', Rule::enum(AutoReplyMatchType::class)],
            'reply_text' => ['required', 'string', 'min:1', 'max:2000'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
