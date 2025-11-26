<?php

namespace App\Repositories;

use App\Models\CustomFieldDefinition;
use Illuminate\Database\Eloquent\Collection;

class CustomFieldDefinitionRepository
{
    public function all(): Collection
    {
        return CustomFieldDefinition::orderBy('name')->get();
    }

    public function find(int $id): ?CustomFieldDefinition
    {
        return CustomFieldDefinition::find($id);
    }

    public function create(array $data): CustomFieldDefinition
    {
        return CustomFieldDefinition::create($data);
    }

    public function update(CustomFieldDefinition $definition, array $data): CustomFieldDefinition
    {
        $definition->update($data);
        return $definition;
    }

    public function delete(CustomFieldDefinition $definition): void
    {
        $definition->delete();
    }
}
