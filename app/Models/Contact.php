<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Contact
 *
 * @property int $id
 * @property string $name
 * @property string|null $primary_email
 * @property string|null $primary_phone
 * @property string|null $gender
 * @property int|null $merged_to_id
 * @property bool $is_active
 */
class Contact extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'primary_email',
        'primary_phone',
        'gender',
        'merged_to_id',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /* ---------------------------
     | Relationships
     |----------------------------*/

    public function emails(): HasMany
    {
        return $this->hasMany(ContactEmail::class);
    }

    public function phones(): HasMany
    {
        return $this->hasMany(ContactPhone::class);
    }

    public function customFields(): HasMany
    {
        return $this->hasMany(ContactCustomField::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(ContactFile::class);
    }

    public function master(): BelongsTo
    {
        return $this->belongsTo(self::class, 'merged_to_id');
    }

    /* ---------------------------
     | Scopes
     |----------------------------*/

    /**
     * Scope a query to only active contacts.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for filtering by name/email/gender (used for AJAX filter)
     * Accepts an array with optional keys: name, email, gender
     */
    public function scopeFilter($query, array $filters = [])
    {
        if (!empty($filters['name'])) {
            $query->where('name', 'like', '%' . $filters['name'] . '%');
        }

        if (!empty($filters['email'])) {
            // search both primary_email and related emails
            $query->where(function ($q) use ($filters) {
                $q->where('primary_email', 'like', '%' . $filters['email'] . '%')
                  ->orWhereHas('emails', function ($qe) use ($filters) {
                      $qe->where('email', 'like', '%' . $filters['email'] . '%');
                  });
            });
        }

        if (!empty($filters['gender'])) {
            $query->where('gender', $filters['gender']);
        }

        return $query;
    }

    /* ---------------------------
     | Helpers / Accessors
     |----------------------------*/

    /**
     * Return primary email (fallback to first email record).
     */
    public function getPrimaryEmailAttribute($value)
    {
        if ($value) {
            return $value;
        }

        $first = $this->emails()->orderByDesc('is_primary')->first();
        return $first ? $first->email : null;
    }

    /**
     * Return primary phone (fallback to first phone record).
     */
    public function getPrimaryPhoneAttribute($value)
    {
        if ($value) {
            return $value;
        }

        $first = $this->phones()->orderByDesc('is_primary')->first();
        return $first ? $first->phone : null;
    }

    /**
     * Whether this contact is merged into another contact.
     */
    public function isMerged(): bool
    {
        return !is_null($this->merged_to_id);
    }
}
