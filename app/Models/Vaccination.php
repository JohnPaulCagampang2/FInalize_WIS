<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Vaccination extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'dog_id',
        'health_worker_id',
        'vaccine_type_id',
        'vaccine_batch_id',
        'vaccination_date',
        'next_due_date',
        'visit_group_id',
        'photo_path',
        'notes',
        'is_synced',
        'synced_at',
    ];

    protected $casts = [
        'vaccination_date' => 'date',
        'next_due_date' => 'date',
        'is_synced' => 'boolean',
        'synced_at' => 'datetime',
    ];

    // Boot method
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($vaccination) {
            if (!$vaccination->visit_group_id) {
                $vaccination->visit_group_id = Str::uuid();
            }
        });
    }

    // Relationships
    public function dog()
    {
        return $this->belongsTo(Dog::class);
    }

    public function healthWorker()
    {
        return $this->belongsTo(User::class, 'health_worker_id');
    }

    public function vaccineType()
    {
        return $this->belongsTo(VaccineType::class);
    }

    public function vaccineBatch()
    {
        return $this->belongsTo(VaccineBatch::class);
    }

    public function certificate()
    {
        return $this->hasOne(VaccinationCertificate::class);
    }

    public function reminders()
    {
        return $this->hasMany(VaccinationReminder::class);
    }

    // Accessors
    public function getIsOverdueAttribute()
    {
        return $this->next_due_date->isPast();
    }

    public function getIsDueSoonAttribute()
    {
        return $this->next_due_date->isFuture() && 
               $this->next_due_date->diffInDays(now()) <= 30;
    }

    public function getDaysUntilDueAttribute()
    {
        return now()->diffInDays($this->next_due_date, false);
    }

    // Scopes
    public function scopeForDog($query, $dogId)
    {
        return $query->where('dog_id', $dogId);
    }

    public function scopeByHealthWorker($query, $workerId)
    {
        return $query->where('health_worker_id', $workerId);
    }

    public function scopeDueForVaccination($query)
    {
        return $query->where('next_due_date', '<=', now());
    }

    public function scopeDueSoon($query, $days = 30)
    {
        return $query->whereBetween('next_due_date', [now(), now()->addDays($days)]);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('vaccination_date', '>=', now()->subDays($days));
    }
}