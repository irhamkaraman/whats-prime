<?php

namespace App\Http\Requests\Device;

use Illuminate\Foundation\Http\FormRequest;

class RequestPairingCodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        $device = $this->route('device');

        return $this->user() !== null && $device !== null && $this->user()->can('update', $device);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'phone_number' => ['required', 'string', 'min:8', 'max:20'],
        ];
    }
}
