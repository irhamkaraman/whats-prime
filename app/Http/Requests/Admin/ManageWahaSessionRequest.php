<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ManageWahaSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'session_name' => ['required', 'string', 'min:1', 'max:64', 'regex:/^[A-Za-z0-9_.-]+$/'],
            'name' => ['nullable', 'string', 'min:2', 'max:100'],
        ];
    }
}
