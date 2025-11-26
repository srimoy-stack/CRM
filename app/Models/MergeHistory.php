<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class MergeHistory
 *
 * Keeps an immutable JSON summary of merges to guarantee "no data loss".
 *
 * @property int $id
 * @property int $master_contact_id
 * @property int $secondary_contact_id
 * @property int|null $merged_by_user_id
 * @property array $summary
 */
class MergeHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'master_contact_id',
        'secondary_contact_id',
        'merged_by_user_id',
        'summary',
        'source',
    ];

    protected $casts = [
        'summary' => 'array',
    ];

    public function master()
    {
        return $this->belongsTo(Contact::class, 'master_contact_id');
    }

    public function secondary()
    {
        return $this->belongsTo(Contact::class, 'secondary_contact_id');
    }

    public function mergedBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'merged_by_user_id');
    }
}
