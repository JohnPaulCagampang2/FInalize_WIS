<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VaccinationReminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'vaccination_id',
        'dog_id',
        'owner_id',
        'reminder_date',
        'reminder_type',
        'status',
        'sent_at',
    ];

    protected $casts = [
        'reminder_date' => 'date',
        'sent_at' => 'datetime',
    ];

    // Relationships
    public function vaccination()
    {
        return $this->belongsTo(Vaccination::class);
    }

    public function dog()
    {
        return $this->belongsTo(Dog::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeDueToday($query)
    {
        return $query->where('reminder_date', '<=', now()->toDateString())
                    ->where('status', 'pending');
    }

    // Methods
    public function markAsSent()
    {
        $this->update([
            'status' => 'sent',
            'sent_at' => now(),
        ]);
    }

    public function markAsFailed()
    {
        $this->update(['status' => 'failed']);
    }
}