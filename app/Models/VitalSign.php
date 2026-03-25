<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VitalSign extends Model
{
    use HasFactory;
    protected $fillable = [
        'patient_id',
        'temprature',
        'heart_rate',
        'blood_pressure',
        'glucose_level',
        'recorded_at'
    ];
    public function patient(){
        return $this->belongsTo(Patient::class);
    }
}
