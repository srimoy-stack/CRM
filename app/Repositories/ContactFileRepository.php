<?php

namespace App\Repositories;

use App\Models\ContactFile;

class ContactFileRepository
{
    /**
     * Find file by id.
     */
    public function find(int $id): ?ContactFile
    {
        return ContactFile::find($id);
    }

    /**
     * List files for a contact.
     */
    public function listByContactId(int $contactId)
    {
        return ContactFile::where('contact_id', $contactId)->get();
    }

    /**
     * Create a new file record.
     */
    public function create(array $data): ContactFile
    {
        return ContactFile::create($data);
    }

    /**
     * Delete file record.
     */
    public function delete(ContactFile $file): bool
    {
        return $file->delete();
    }
}
