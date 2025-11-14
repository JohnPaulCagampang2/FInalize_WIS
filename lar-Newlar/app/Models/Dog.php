<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dog extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'dog_name',
        'breed',
        'birth_year',
        'birth_month',
        'purok',
        'owner_name',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    // Add this new relationship
    public function vaccinations()
    {
        return $this->hasMany(Vaccination::class);
    }

    // Add this new method
    public function getLatestVaccinationAttribute()
    {
        return $this->vaccinations()->latest('vaccination_date')->first();
    }

    public function getVaccinationStatusAttribute()
    {
        $latest = $this->latestVaccination;
        
        if (!$latest) {
            return 'never_vaccinated';
        }
        
        if ($latest->is_overdue) {
            return 'overdue';
        }
        
        if ($latest->is_due_soon) {
            return 'due_soon';
        }
        
        return 'up_to_date';
    }

    public function getAgeAttribute()
    {
        $currentYear = date('Y');
        $currentMonth = date('n');
        
        $years = $currentYear - $this->birth_year;
        $months = $currentMonth - $this->birth_month;
        
        if ($months < 0) {
            $years--;
            $months += 12;
        }
        
        return [
            'years' => $years,
            'months' => $months
        ];
    }
}