<?php

namespace App\Http\Requests\ClientDocument;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'document' => [
                'required',
                'file',
                'max:20480',
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv,jpg,jpeg,png,gif,zip',
            ],
            'label' => ['nullable', 'string', 'max:200'],
        ];
    }

    public function messages(): array
    {
        return [
            'document.max'   => 'The document must not be larger than 20 MB.',
            'document.mimes' => 'Unsupported file type. Allowed: PDF, Word, Excel, PowerPoint, images, and ZIP.',
        ];
    }
}
