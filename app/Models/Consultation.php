<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
      use HasFactory;
      protected $fillable = [
           'appointment_id',
           'notes',
           'vedio_session_id'
      ];
    public function appointment(){
        return $this->belongsTo(Appointment::class);
    }
    public function medicalRecord(){
        return $this->hasOne(MedicalRecord::class);
    }
}
