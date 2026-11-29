<?php

namespace App\Http\Requests\AutoReply;

use App\Enums\AutoReplyMatchType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAutoReplyRuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        $rule = $this->route('autoReplyRule');

        return $this->user() !== null && $rule !== null && $this->user()->can('update', $rule);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'keyword' => ['required', 'string', 'min:1', 'max:100'],
            'match_type' => ['required', Rule::enum(AutoReplyMatchType::class)],
            'reply_text' => ['required', 'string', 'min:1', 'max:2000'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
