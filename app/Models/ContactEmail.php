<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ContactEmail
 *
 * @property int $id
 * @property int $contact_id
 * @property string $email
 * @property bool $is_primary
 */
class ContactEmail extends Model
{
    use HasFactory;

    protected $fillable = [
        'contact_id',
        'email',
        'is_primary',
        'created_by',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }
}
