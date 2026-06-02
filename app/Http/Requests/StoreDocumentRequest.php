<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'folder_id'   => 'nullable|exists:folders,id',
            'is_public'   => 'nullable|boolean',
            'file'        => 'required|file|max:51200|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,gif,webp',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'សូមបញ្ចូលចំណងជើងឯកសារ',
            'file.required'  => 'សូមជ្រើសឯកសារ',
            'file.max'       => 'ឯកសារមិនអាចលើស 50MB',
            'file.mimes'     => 'ប្រភេទឯកសារ: PDF, Word, PowerPoint, Excel, រូបភាព',
        ];
    }
}
