<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\HandlesValidation;

class UpdateContactRequest extends FormRequest
{
    use HandlesValidation;

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        // same as store, allow nullable
        return [
            'name' => ['sometimes','required', 'string', 'max:255'],
            'primary_email' => ['nullable', 'email', 'max:255'],
            'primary_phone' => ['nullable', 'string', 'max:50'],
            'gender' => ['nullable', 'in:male,female,other'],
            'emails' => ['nullable', 'array'],
            'emails.*' => ['nullable', 'email', 'max:255'],
            'phones' => ['nullable', 'array'],
            'phones.*' => ['nullable', 'string', 'max:50'],
            'custom_fields' => ['nullable', 'array'],
            'files' => ['nullable', 'array'],
            'files.profile_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
           'files.additional_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,txt', 'max:5120'],

        ];
    }
}
