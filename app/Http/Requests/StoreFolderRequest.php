<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFolderRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'icon'        => 'nullable|string|max:50',
            'color'       => 'nullable|string|max:7',
            'parent_id'   => 'nullable|exists:folders,id',
            'subject_id'  => 'nullable|exists:subjects,id',
            'is_public'   => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'សូមបញ្ចូលឈ្មោះថត',
            'name.max'      => 'ឈ្មោះថតមិនអាចលើស 100 តួអក្សរ',
        ];
    }
}
