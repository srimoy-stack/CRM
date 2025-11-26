<?php

namespace App\Services;

use App\Repositories\CustomFieldDefinitionRepository;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Illuminate\Support\Str;

class CustomFieldDefinitionService
{
    protected CustomFieldDefinitionRepository $repo;

    protected array $allowedTypes = [
        'text', 'number', 'date',
        'select', 'textarea', 'checkbox', 'radio'
    ];

    public function __construct(CustomFieldDefinitionRepository $repo)
    {
        $this->repo = $repo;
    }

    public function listAll()
    {
        return $this->repo->all();
    }

    public function find(int $id)
    {
        return $this->repo->find($id);
    }

    /**
     * CREATE CUSTOM FIELD
     */
    public function create(array $data)
    {
        // Use name directly (from form)
        if (empty($data['name'])) {
            throw ValidationException::withMessages(['name' => 'Field name is required.']);
        }

        // Generate a safe key automatically
        $data['key'] = Str::slug($data['name'], '_');

        // Validate final payload
        $this->validatePayload($data);

        // Normalize metadata
        $data['metadata'] = $this->normalizeMetadata(Arr::get($data, 'metadata', []));

        return DB::transaction(function () use ($data) {
            return $this->repo->create([
                'name'       => $data['name'],
                'key'        => $data['key'],
                'field_type' => $data['field_type'],
                'metadata'   => $data['metadata'],
            ]);
        });
    }

    /**
     * UPDATE CUSTOM FIELD
     */
    public function update($definition, array $data)
    {
        // Ensure name is set (from form)
        if (empty($data['name'])) {
            throw ValidationException::withMessages(['name' => 'Field name is required.']);
        }

        // Handle options if provided
        if (!empty($data['options'])) {
            $opts = explode(',', $data['options']);
            $data['metadata'] = [
                'options' => array_values(array_filter(array_map('trim', $opts)))
            ];
        } else {
            // Keep existing metadata if no options provided
            $data['metadata'] = $definition->metadata ?? [];
        }

        if (isset($data['metadata'])) {
            $data['metadata'] = $this->normalizeMetadata($data['metadata']);
        }

        $this->validatePayload($data, $definition->id);

        return DB::transaction(function () use ($definition, $data) {
            return $this->repo->update($definition, $data);
        });
    }

    /**
     * DELETE CUSTOM FIELD
     */
    public function delete($definition): void
    {
        // Check if field is used by any contact
        if ($definition->isInUse()) {
            throw new RuntimeException('Cannot delete: Custom field is used by contacts.');
        }

        $this->repo->delete($definition);
    }

    /**
     * VALIDATION
     */
    protected function validatePayload(array $data, ?int $updatingId = null): void
    {
        $errors = [];

        if (empty($data['name'])) {
            $errors['name'][] = 'Field name is required.';
        }

        if (empty($data['field_type']) || !in_array($data['field_type'], $this->allowedTypes, true)) {
            $errors['field_type'][] = 'Invalid field type.';
        }

        // Select/Radio/Checkbox MUST have options
        if (in_array($data['field_type'], ['select', 'radio', 'checkbox'])) {
            $opts = Arr::get($data, 'metadata.options', []);
            if (empty($opts)) {
                $errors['metadata.options'][] = 'Options are required for dropdown/select fields.';
            }
        }

        if (!empty($errors)) {
            throw ValidationException::withMessages($errors);
        }
    }

    protected function normalizeMetadata(array $metadata): array
    {
        if (!isset($metadata['options'])) {
            $metadata['options'] = [];
        }

        if (!is_array($metadata['options'])) {
            $metadata['options'] = [];
        }

        $metadata['options'] = array_values(array_unique(
            array_filter(array_map('trim', $metadata['options']), fn($o) => $o !== '')
        ));

        return $metadata;
    }
}