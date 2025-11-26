<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ContactFile
 *
 * Holds uploaded files for contacts (profile images, documents).
 *
 * @property int $id
 * @property int $contact_id
 * @property string $type
 * @property string $path
 * @property string|null $original_name
 * @property array|null $metadata
 */
class ContactFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'contact_id',
        'type',
        'path',
        'original_name',
        'mime_type',
        'size',
        'metadata',
        'uploaded_by',
    ];

    protected $casts = [
        'metadata' => 'array',
        'size' => 'integer',
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    /**
     * Get a public URL for the file (uses disk configured in FILESYSTEM_DISK).
     */
    public function getUrlAttribute(): ?string
    {
        if (!$this->path) {
            return null;
        }

        return \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($this->path);
    }
}
