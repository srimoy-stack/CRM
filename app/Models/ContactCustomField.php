<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ContactCustomField
 *
 * Stores the value of a custom field for a contact.
 *
 * @property int $id
 * @property int $contact_id
 * @property int $custom_field_definition_id
 * @property string|null $value
 */
class ContactCustomField extends Model
{
    use HasFactory;

    protected $fillable = [
        'contact_id',
        'custom_field_definition_id',
        'value',
        'created_by',
    ];

    protected $casts = [
        // store JSON text as string; business logic handles parsing for complex types
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function definition()
    {
        return $this->belongsTo(CustomFieldDefinition::class, 'custom_field_definition_id');
    }
}
