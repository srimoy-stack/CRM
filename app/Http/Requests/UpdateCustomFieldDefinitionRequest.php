<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomFieldDefinitionRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('custom-fields') ?? $this->route('id');
        
        return [
            'name'       => 'required|string|max:150|unique:custom_field_definitions,name,' . $id,
            'field_type' => 'required|in:text,number,date,select,textarea,checkbox,radio',
            'options'    => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'name.required'   => 'Field name is required.',
            'name.unique'     => 'Field name already exists.',
            'field_type.required' => 'Field type is required.',
        ];
    }
}