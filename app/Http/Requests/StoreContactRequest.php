<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HandlesValidation;

class StoreContactRequest extends FormRequest
{
    use HandlesValidation;

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            // top-level primary_email optional; emails[] may be used
            'primary_email' => ['nullable', 'email', 'max:255'],
            'primary_phone' => ['nullable', 'string', 'max:50'],
            'gender' => ['nullable', 'in:male,female,other'],

            // array of emails
            'emails' => ['nullable', 'array'],
            'emails.*' => ['nullable', 'email', 'max:255'],

            // array of phones
            'phones' => ['nullable', 'array'],
            'phones.*' => ['nullable', 'string', 'max:50'],

            // custom fields: keys are definition ids
            'custom_fields' => ['nullable', 'array'],

            // files
            'files' => ['nullable', 'array'],
            'files.profile_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
           'files.additional_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,txt', 'max:5120'],

        ];
    }
}
