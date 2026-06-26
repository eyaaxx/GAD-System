<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Chat;
use App\Models\Role;
use App\Models\Complaint;
use App\Models\Announcement;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, HasUuids,  Notifiable;

    protected $primaryKey = 'user_id';
    protected $keyType = 'string';
    public $incrementing = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'role_id',
        'email',
        'password',
        'firstname',
        'lastname',
        'middlename',
        'contact',
        'gender',
        'course',
        'profile_picture',
        'status',
        'built_in',
    ];

    protected $attributes = [
        'role_id' => 'bab7152a-ad86-4f0e-84d4-ea50a3ba5118',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'built_in' => 'boolean',
        ];
    }

    protected static function booted()
    {
        static::saving(function ($user) {
            foreach (['firstname', 'middlename', 'lastname'] as $field) {
                if (!empty($user->$field)) {
                    $user->$field = ucwords(strtolower($user->$field));
                }
            }
        });
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function isAdmin(): bool
    {
        return $this->role?->role_name === 'Admin';
    }

    public function isAuthorOf($model): bool
    {
        return $this->user_id === $model->user_id;
    }

    public function canManage($model): bool
    {
        return $this->isAdmin() || $this->isAuthorOf($model);
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class, 'user_id');
    }

    public function sentMessages()
    {
        return $this->hasMany(Chat::class, 'sender_id', 'user_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Chat::class, 'receiver_id', 'user_id');
    }

    public function unreadAnnouncementsCount()
    {
        return Announcement::count();
    }
}
