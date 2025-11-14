<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class VaccineBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'vaccine_type_id',
        'batch_number',
        'manufacturer',
        'expiry_date',
        'quantity_received',
        'quantity_remaining',
        'purok',
        'received_date',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'received_date' => 'date',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function vaccineType()
    {
        return $this->belongsTo(VaccineType::class);
    }

    public function vaccinations()
    {
        return $this->hasMany(Vaccination::class);
    }

    // Accessors
    public function getIsExpiredAttribute()
    {
        return Carbon::parse($this->expiry_date)->isPast();
    }

    public function getDaysUntilExpiryAttribute()
    {
        return Carbon::now()->diffInDays($this->expiry_date, false);
    }

    public function getUsagePercentageAttribute()
    {
        if ($this->quantity_received == 0) return 0;
        return round((($this->quantity_received - $this->quantity_remaining) / $this->quantity_received) * 100, 2);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where('expiry_date', '>', now());
    }

    public function scopeForPurok($query, $purok)
    {
        return $query->where('purok', $purok);
    }

    public function scopeAvailable($query)
    {
        return $query->where('quantity_remaining', '>', 0)
                    ->where('expiry_date', '>', now())
                    ->where('is_active', true);
    }

    // Methods
    public function decrementQuantity($amount = 1)
    {
        $this->decrement('quantity_remaining', $amount);
    }
}
