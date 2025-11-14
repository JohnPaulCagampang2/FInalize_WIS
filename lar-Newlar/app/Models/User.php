<?php

// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
    'full_name',
    'username',
    'password',
    'role',
    'purok',
    'status',           // ✅ new
    'approved_by',      // ✅ new
    'approved_at',      // ✅ new
    'rejection_reason', // ✅ new
];


    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

        public function sendPasswordResetNotification($token)
    {
        $resetUrl = url(route('password.reset', [
            'token' => $token,
            'email' => $this->email,
        ], false));

        \Mail::send('emails.reset-password-email', ['resetUrl' => $resetUrl], function($message) {
            $message->to($this->email)
                    ->subject('Reset Your Password - Dog Vaccination System');
        });
    }
    
    // Relationships
    public function dogs()
    {
        return $this->hasMany(Dog::class, 'owner_id');
    }

    // Role checking methods
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isHealthWorker()
    {
        return $this->role === 'health_worker';
    }

    public function isOwner()
    {
        return $this->role === 'owner';
    }
    public function messages()
{
    return $this->hasMany(Message::class, 'sender_id');
}

public function receivedMessages()
{
    return $this->hasMany(Message::class, 'receiver_id');
}

public function passwordResetRequests()
{
    return $this->hasMany(PasswordResetRequest::class);
}
}