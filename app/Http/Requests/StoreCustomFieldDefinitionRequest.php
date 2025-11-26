<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HandlesValidation;

class StoreCustomFieldDefinitionRequest extends FormRequest
{
    use HandlesValidation;

    public function authorize(): bool
    {
        // optionally restrict to admin role
        return $this->user() !== null;
    }

public function rules(): array
{
    return [
        'name' => ['required', 'string', 'max:255'],  // FIXED: label → name

        'field_type' => [
            'required',
            'string',
            'in:text,number,date,select,textarea,checkbox,radio'
        ],

        'metadata' => ['nullable', 'array'],

        // For dropdown / checkbox / radio options
        'metadata.options' => ['nullable', 'array'],

        'metadata.options.*' => [
            'nullable',
            'string',
            'distinct',
            'max:255'
        ],
    ];
}

}
