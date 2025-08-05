<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlacklistedUser extends Model
{
    protected $fillable = [
    'user_id', // Adicione esta linha
    'name',
    'reason',
    'added_by_id',
];

    public function addedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'added_by_id');
    }
}
