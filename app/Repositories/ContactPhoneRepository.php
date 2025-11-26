<?php
namespace App\Repositories;

use App\Models\ContactPhone;
use Illuminate\Support\Collection;

class ContactPhoneRepository
{
    public function listByContactId(int $contactId): Collection
    {
        return ContactPhone::where('contact_id', $contactId)->get();
    }

    public function existsForContact(int $contactId, string $phone): bool
    {
        return ContactPhone::where('contact_id', $contactId)
            ->where('phone', $phone)->exists();
    }

    public function create(array $data): ContactPhone
    {
        return ContactPhone::create($data);
    }
}
