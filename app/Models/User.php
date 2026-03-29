<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'location',
        'last_login',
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
            'last_login' => 'datetime',
            'last_seen_at' => 'datetime',
        ];
    }

    // Relationships
    public function patientProfile()
    {
        return $this->hasOne(PatientProfile::class);
    }

    public function nurseProfile()
    {
        return $this->hasOne(NurseProfile::class);
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function conversations()
    {
        return Conversation::where('user_one_id', $this->id)
            ->orWhere('user_two_id', $this->id)
            ->orderBy('last_message_at', 'desc')
            ->get();
    }

    public function unreadMessagesCount()
    {
        return Message::where('receiver_id', $this->id)
            ->where('is_read', false)
            ->count();
    }

    // Helper methods
    public function isPatient()
    {
        return $this->role === 'patient';
    }

    public function isNurse()
    {
        return $this->role === 'nurse';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // Activity Tracking Methods

    /**
     * Update the user's last seen timestamp
     */
    public function updateLastSeen()
    {
        $this->last_seen_at = now();
        $this->save();
    }

    /**
     * Check if user is currently online (active within last 5 minutes)
     */
    public function isOnline()
    {
        if (!$this->last_seen_at) {
            return false;
        }

        return $this->last_seen_at->diffInMinutes(now()) < 5;
    }

    /**
     * Get human-readable last seen text
     */
    public function getLastSeenTextAttribute()
    {
        if (!$this->last_seen_at) {
            return 'Never';
        }

        if ($this->isOnline()) {
            return 'Active now';
        }

        return 'Last seen ' . $this->last_seen_at->diffForHumans();
    }
}
