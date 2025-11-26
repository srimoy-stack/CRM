<?php
namespace App\Repositories;

use App\Models\ContactCustomField;
use Illuminate\Support\Collection;

class ContactCustomFieldRepository
{
    public function listByContactId(int $contactId): Collection
    {
        return ContactCustomField::where('contact_id', $contactId)->get();
    }

    public function findByContactAndDefinition(int $contactId, int $definitionId): ?ContactCustomField
    {
        return ContactCustomField::where('contact_id', $contactId)
            ->where('custom_field_definition_id', $definitionId)
            ->first();
    }

    public function create(array $data): ContactCustomField
    {
        return ContactCustomField::create($data);
    }
}
