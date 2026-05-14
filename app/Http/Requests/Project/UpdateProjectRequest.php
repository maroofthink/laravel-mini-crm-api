<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id'   => ['sometimes', 'integer', 'exists:clients,id'],
            'title'       => ['sometimes', 'string', 'min:3', 'max:200'],
            'description' => ['nullable', 'string', 'max:5000'],
            'budget'      => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'start_date'  => ['nullable', 'date'],
            'due_date'    => ['nullable', 'date', 'after_or_equal:start_date'],
            'status'      => ['sometimes', Rule::in(['planned', 'active', 'on_hold', 'completed', 'cancelled'])],
        ];
    }
}
