<?php

namespace App\Services;

use App\Repositories\ContactRepository;
use App\Repositories\ContactEmailRepository;
use App\Repositories\ContactPhoneRepository;
use App\Repositories\ContactCustomFieldRepository;
use App\Repositories\ContactFileRepository;
use App\Repositories\MergeHistoryRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

class MergeService
{
    protected ContactRepository $contacts;
    protected ContactEmailRepository $emails;
    protected ContactPhoneRepository $phones;
    protected ContactCustomFieldRepository $customFields;
    protected ContactFileRepository $files;
    protected MergeHistoryRepository $histories;

    public function __construct(
        ContactRepository $contacts,
        ContactEmailRepository $emails,
        ContactPhoneRepository $phones,
        ContactCustomFieldRepository $customFields,
        ContactFileRepository $files,
        MergeHistoryRepository $histories
    ) {
        $this->contacts = $contacts;
        $this->emails = $emails;
        $this->phones = $phones;
        $this->customFields = $customFields;
        $this->files = $files;
        $this->histories = $histories;
    }

    /**
     * Merge secondary contact INTO master contact.
     *
     * Returns a summary array.
     */
    public function merge(int $masterId, int $secondaryId, ?int $actorUserId = null, array $policies = []): array
    {
        if ($masterId === $secondaryId) {
            throw new \InvalidArgumentException('Master and secondary must differ.');
        }

        return DB::transaction(function () use ($masterId, $secondaryId, $actorUserId, $policies) {
            // lock rows to avoid races
            $firstId = min($masterId, $secondaryId);
            $secondId = max($masterId, $secondaryId);

            $first = $this->contacts->findForUpdate($firstId);
            $second = $this->contacts->findForUpdate($secondId);

            $master = $first->id === $masterId ? $first : $second;
            $secondary = $first->id === $masterId ? $second : $first;

            if (!$master || !$secondary) {
                throw new \RuntimeException('Contacts not found for merging.');
            }

            if ($secondary->merged_to_id === $master->id) {
                return [
                    'status' => 'noop',
                    'message' => 'Secondary already merged into master.',
                ];
            }

            $summary = [
                'master_id' => $master->id,
                'secondary_id' => $secondary->id,
                'timestamp' => now()->toDateTimeString(),
                'actions' => [],
            ];

            // fields to copy if master blank
            $scalarFields = ['name', 'primary_email', 'primary_phone', 'gender'];

            foreach ($scalarFields as $field) {
                if (empty($master->{$field}) && !empty($secondary->{$field})) {
                    $master->{$field} = $secondary->{$field};
                    $summary['actions'][] = "Copied field {$field} from secondary";
                }
            }

            $this->contacts->save($master);

            // copy emails
            foreach ($this->emails->listByContactId($secondary->id) as $r) {
                $email = trim($r->email);
                if (!$this->emails->existsForContact($master->id, $email)) {
                    $this->emails->create([
                        'contact_id' => $master->id,
                        'email' => $email,
                        'is_primary' => false,
                        'created_by' => $actorUserId,
                    ]);
                    $summary['actions'][] = "Added email {$email}";
                }
            }

            // copy phones
            foreach ($this->phones->listByContactId($secondary->id) as $r) {
                $phone = trim($r->phone);
                if (!$this->phones->existsForContact($master->id, $phone)) {
                    $this->phones->create([
                        'contact_id' => $master->id,
                        'phone' => $phone,
                        'is_primary' => false,
                        'created_by' => $actorUserId,
                    ]);
                    $summary['actions'][] = "Added phone {$phone}";
                }
            }

            // copy custom fields
            foreach ($this->customFields->listByContactId($secondary->id) as $cf) {
                $defId = $cf->custom_field_definition_id;
                $existing = $this->customFields->findByContactAndDefinition($master->id, $defId);
                if (!$existing) {
                    $this->customFields->create([
                        'contact_id' => $master->id,
                        'custom_field_definition_id' => $defId,
                        'value' => $cf->value,
                        'created_by' => $actorUserId,
                    ]);
                    $summary['actions'][] = "Copied custom field {$defId}";
                }
            }

            // copy file records (do not duplicate physical files)
            foreach ($this->files->listByContactId($secondary->id) as $f) {
                // create a new DB record pointing to same path
                $this->files->create([
                    'contact_id' => $master->id,
                    'type' => $f->type,
                    'path' => $f->path,
                    'original_name' => $f->original_name,
                    'mime_type' => $f->mime_type,
                    'size' => $f->size,
                    'metadata' => $f->metadata,
                    'uploaded_by' => $f->uploaded_by,
                ]);
                $summary['actions'][] = "Copied file record {$f->original_name}";
            }

            // mark secondary merged
            $this->contacts->markMerged($secondary, $master, $actorUserId);

            // create history record
            $this->histories->create([
                'master_contact_id' => $master->id,
                'secondary_contact_id' => $secondary->id,
                'merged_by_user_id' => $actorUserId,
                'summary' => $summary,
                'source' => Arr::get($policies, 'source', 'manual'),
            ]);

            // optional event
            event(new \App\Events\ContactMerged($master, $secondary, $summary));

            return [
                'status' => 'success',
                'message' => 'Merged successfully',
                'summary' => $summary,
            ];
        }, 5);
    }
}
