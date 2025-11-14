<?php

// app/Models/VaccineType.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VaccineType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'recommended_interval_months',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function batches()
    {
        return $this->hasMany(VaccineBatch::class);
    }

    public function vaccinations()
    {
        return $this->hasMany(Vaccination::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
