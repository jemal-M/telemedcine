<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'date_of_birth',
        'gender',
        'address'
        
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
    public function medicalrecords(){
          
        return $this->hasMany(MedicalRecord::class);

    }
    public function vitalSigns(){
        return $this->hasMany(VitalSign::class)->orderBy('recorded_at','desc');

    }
}
