<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabTest extends Model
{
     use HasFactory;
    protected $fillable = [
        'test_name',
        'medical_record_id',
        'status'
    ];
    public function medicalRecord(){
              return $this->belongsTo(MedicalRecord::class);
    }
    public function labResult(){
        return $this->hasOne(LabResult::class);
    }
}
