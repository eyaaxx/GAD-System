<?php

namespace App\Models;

use App\Models\User;
use App\Models\NotificationRecipient;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Notification extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'notifications';
    protected $primaryKey = 'n_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'message',
        'category',
        'route',
        'route_id',
        'roles',
        'user_ids',
        'sender_id',
    ];

    protected $casts = [
        'roles' => 'array',
        'user_ids' => 'array',
    ];

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id', 'user_id');
    }

    public function recipients(): HasMany
    {
        return $this->hasMany(NotificationRecipient::class, 'n_id', 'n_id');
    }
}
