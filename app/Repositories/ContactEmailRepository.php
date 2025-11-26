<?php
namespace App\Repositories;

use App\Models\ContactEmail;
use Illuminate\Support\Collection;

class ContactEmailRepository
{
    public function listByContactId(int $contactId): Collection
    {
        return ContactEmail::where('contact_id', $contactId)->get();
    }

    public function existsForContact(int $contactId, string $email): bool
    {
        return ContactEmail::where('contact_id', $contactId)
            ->whereRaw('LOWER(email) = ?', [mb_strtolower($email)])->exists();
    }

    public function create(array $data): ContactEmail
    {
        return ContactEmail::create($data);
    }
}
