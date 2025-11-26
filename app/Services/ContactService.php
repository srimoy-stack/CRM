<?php

namespace App\Services;

use App\Models\Contact;
use App\Models\ContactEmail;
use App\Models\ContactPhone;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

use App\Repositories\ContactRepository;
use App\Repositories\ContactEmailRepository;
use App\Repositories\ContactPhoneRepository;
use App\Repositories\ContactCustomFieldRepository;
use App\Repositories\ContactFileRepository;

class ContactService
{
    protected ContactRepository $contacts;
    protected ContactEmailRepository $emails;
    protected ContactPhoneRepository $phones;
    protected ContactCustomFieldRepository $customFields;
    protected ContactFileRepository $files;

    public function __construct(
        ContactRepository $contacts,
        ContactEmailRepository $emails,
        ContactPhoneRepository $phones,
        ContactCustomFieldRepository $customFields,
        ContactFileRepository $files
    ) {
        $this->contacts = $contacts;
        $this->emails = $emails;
        $this->phones = $phones;
        $this->customFields = $customFields;
        $this->files = $files;
    }

    /**
     * Create a new contact with relationships.
     */
    public function create(array $data, ?int $actorId = null): Contact
    {
        try {
            return DB::transaction(function () use ($data, $actorId) {

                // Create base contact
                $contact = $this->contacts->save(new Contact($data));

                $this->storeEmails($contact->id, $data['emails'] ?? [], $actorId);
                $this->storePhones($contact->id, $data['phones'] ?? [], $actorId);
                $this->storeCustomFields($contact->id, $data['custom_fields'] ?? [], $actorId);
                $this->storeFiles($contact->id, $data['files'] ?? [], $actorId);

                return $contact->fresh();
            });

        } catch (\Throwable $e) {
            Log::error("Contact creation failed: " . $e->getMessage(), ['data' => $data]);
            throw $e;
        }
    }

    /**
     * Update an existing contact.
     */
    public function update(Contact $contact, array $data, ?int $actorId = null): Contact
    {
        try {
            return DB::transaction(function () use ($contact, $data, $actorId) {

                $contact->fill($data);
                $this->contacts->save($contact);

                if (array_key_exists('emails', $data)) {
                    ContactEmail::where('contact_id', $contact->id)->delete();
                    $this->storeEmails($contact->id, $data['emails'], $actorId);
                }

                if (array_key_exists('phones', $data)) {
                    ContactPhone::where('contact_id', $contact->id)->delete();
                    $this->storePhones($contact->id, $data['phones'], $actorId);
                }

                if (array_key_exists('custom_fields', $data)) {
                    $this->storeOrUpdateCustomFields($contact->id, $data['custom_fields'], $actorId);
                }

                if (!empty($data['files'])) {
                    $this->storeFiles($contact->id, $data['files'], $actorId);
                }

                return $contact->fresh();
            });

        } catch (\Throwable $e) {
            Log::error("Contact update failed: " . $e->getMessage(), ['contact_id' => $contact->id]);
            throw $e;
        }
    }


    /**
     * Soft delete a contact.
     */
    public function delete(Contact $contact): bool
    {
        return DB::transaction(function () use ($contact) {
            $contact->delete();
            return true;
        });
    }

    /* ============================================================
        PRIVATE HELPERS
    ============================================================ */

    private function storeEmails(int $contactId, array $emails, ?int $actorId): void
    {
        foreach ($emails as $i => $email) {
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->emails->create([
                    'contact_id' => $contactId,
                    'email' => trim($email),
                    'is_primary' => ($i === 0),
                    'created_by' => $actorId,
                ]);
            }
        }
    }

    private function storePhones(int $contactId, array $phones, ?int $actorId): void
    {
        foreach ($phones as $i => $phone) {
            $clean = trim($phone);
            if ($clean !== '') {
                $this->phones->create([
                    'contact_id' => $contactId,
                    'phone' => $clean,
                    'is_primary' => ($i === 0),
                    'created_by' => $actorId,
                ]);
            }
        }
    }

    private function storeCustomFields(int $contactId, array $fields, ?int $actorId): void
    {
        foreach ($fields as $defId => $value) {
            $this->customFields->create([
                'contact_id' => $contactId,
                'custom_field_definition_id' => (int)$defId,
                'value' => is_array($value) ? json_encode($value) : (string)$value,
                'created_by' => $actorId,
            ]);
        }
    }

    private function storeOrUpdateCustomFields(int $contactId, array $fields, ?int $actorId): void
    {
        foreach ($fields as $defId => $value) {
            $existing = $this->customFields->findByContactAndDefinition($contactId, (int)$defId);

            if ($existing) {
                $existing->value = is_array($value) ? json_encode($value) : (string)$value;
                $existing->save();
            } else {
                $this->customFields->create([
                    'contact_id' => $contactId,
                    'custom_field_definition_id' => (int)$defId,
                    'value' => is_array($value) ? json_encode($value) : (string)$value,
                    'created_by' => $actorId,
                ]);
            }
        }
    }

    /**
     * Store files WITHOUT any image processing (NO GD REQUIRED).
     */
    private function storeFiles(int $contactId, array $files, ?int $actorId): void
    {
        foreach ($files as $type => $uploaded) {
            if (!($uploaded instanceof UploadedFile)) {
                continue;
            }

            $filename = Str::uuid()->toString() . '.' . $uploaded->getClientOriginalExtension();
            $path = $uploaded->storeAs("contacts/{$contactId}", $filename, 'public');

            $this->files->create([
                'contact_id' => $contactId,
                'type' => $type,
                'path' => $path,
                'original_name' => $uploaded->getClientOriginalName(),
                'mime_type' => $uploaded->getMimeType(),
                'size' => $uploaded->getSize(),
                'uploaded_by' => $actorId,
            ]);
        }
    }
}
