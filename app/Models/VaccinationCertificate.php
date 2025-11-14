<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VaccinationCertificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'vaccination_id',
        'certificate_number',
        'qr_code_path',
        'pdf_path',
        'generated_at',
        'downloaded_by_owner',
    ];

    protected $casts = [
        'generated_at' => 'datetime',
        'downloaded_by_owner' => 'boolean',
    ];

    // Relationships
    public function vaccination()
    {
        return $this->belongsTo(Vaccination::class);
    }

    // Methods
    public function markAsDownloaded()
    {
        $this->update(['downloaded_by_owner' => true]);
    }
}