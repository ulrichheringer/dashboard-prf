<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property \Illuminate\Support\Carbon $date
 * @property int $required_prints
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @method static \Database\Factories\DailyGoalFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DailyGoal newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DailyGoal newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DailyGoal query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DailyGoal whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DailyGoal whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DailyGoal whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DailyGoal whereRequiredPrints($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DailyGoal whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DailyGoal whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DailyGoal whereUserId($value)
 * @mixin \Eloquent
 */
class DailyGoal extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'required_prints',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date:Y-m-d',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
