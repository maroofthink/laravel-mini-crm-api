<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $clientId = $this->route('client')?->id;

        return [
            'name'         => ['sometimes', 'string', 'min:2', 'max:150'],
            'email'        => ['sometimes', 'email', 'max:191', Rule::unique('clients', 'email')->ignore($clientId)],
            'phone'        => ['nullable', 'string', 'max:30'],
            'company_name' => ['nullable', 'string', 'max:200'],
            'address'      => ['nullable', 'string', 'max:500'],
            'status'       => ['sometimes', Rule::in(['active', 'inactive', 'archived'])],
            'notes'        => ['nullable', 'string', 'max:2000'],
        ];
    }
}
