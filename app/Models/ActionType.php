<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Submission> $submissions
 * @property-read int|null $submissions_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActionType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActionType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActionType query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActionType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActionType whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActionType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActionType whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ActionType whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ActionType extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }
}
