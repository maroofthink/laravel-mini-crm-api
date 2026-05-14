<?php

namespace App\Http\Requests\Note;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'notable_type' => ['required', 'string', Rule::in(['client', 'task'])],
            'notable_id'   => ['required', 'integer'],
            'title'        => ['nullable', 'string', 'max:200'],
            'body'         => ['required', 'string', 'max:10000'],
        ];
    }
}
