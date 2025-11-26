<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MergeContactsRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'master_id' => ['required', 'integer', 'exists:contacts,id'],
            'secondary_id' => ['required', 'integer', 'exists:contacts,id'],
        ];
    }
}
