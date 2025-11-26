<?php

namespace App\Repositories;

use App\Models\Contact;
use Illuminate\Database\Eloquent\Builder;

class ContactRepository
{
    public function findForUpdate(int $id): ?Contact
    {
        return Contact::where('id', $id)->lockForUpdate()->first();
    }

    public function find(int $id): ?Contact
    {
        return Contact::find($id);
    }

    public function save(Contact $contact): Contact
    {
        $contact->save();
        return $contact;
    }

    public function markMerged(Contact $secondary, Contact $master, ?int $byUserId = null): Contact
    {
        $secondary->merged_to_id = $master->id;
        $secondary->is_active = false;
        if ($byUserId !== null) {
            $secondary->updated_by = $byUserId;
        }
        $secondary->save();
        return $secondary;
    }

    public function query(): Builder
    {
        return Contact::query();
    }
}
