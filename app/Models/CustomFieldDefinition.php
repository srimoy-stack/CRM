<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomFieldDefinition extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'key',
        'field_type',
        'metadata',
        'is_required',
        'is_visible',
        'created_by',
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_required' => 'boolean',
        'is_visible' => 'boolean',
    ];

    /**
     * Relationship to custom field values
     */
    public function values()
    {
        return $this->hasMany(ContactCustomField::class, 'custom_field_definition_id');
    }

    /**
     * Check if field is used by any contact
     */
    public function isInUse(): bool
    {
        return $this->values()->exists();
    }
}