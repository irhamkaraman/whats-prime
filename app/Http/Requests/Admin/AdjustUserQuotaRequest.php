<?php

namespace App\Http\Requests\Admin;

use App\Enums\QuotaType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdjustUserQuotaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'quota_type' => ['required', Rule::enum(QuotaType::class)],
            'delta' => ['required', 'integer', 'min:-100000', 'max:1000000'],
            'max_devices' => ['nullable', 'integer', 'min:1', 'max:50'],
            'reason' => ['required', 'string', 'min:3', 'max:255'],
        ];
    }
}
