<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabResult extends Model
{
   use HasFactory;
   protected $fillable = [
    'lab_test_id',
    'result'
   ];
   public function labTest(){
      return $this->belongsTo(LabResult::class);
   }
}
