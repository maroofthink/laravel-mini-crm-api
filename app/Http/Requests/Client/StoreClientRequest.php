<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'min:2', 'max:150'],
            'email'        => ['required', 'email', 'max:191', 'unique:clients,email'],
            'phone'        => ['nullable', 'string', 'max:30'],
            'company_name' => ['nullable', 'string', 'max:200'],
            'address'      => ['nullable', 'string', 'max:500'],
            'status'       => ['sometimes', Rule::in(['active', 'inactive', 'archived'])],
            'notes'        => ['nullable', 'string', 'max:2000'],
        ];
    }
}
