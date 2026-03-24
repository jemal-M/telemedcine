<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clinic extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
    ];
    public function users()
    {
        return $this->belongsToMany(User::class);
    }
    public function doctors(){
          
        return $this->hasManyThrough(Doctor::class,User::class);

    }
    public function patients(){
        return $this->hasManyThrough(Patient::class, User::class);

    }


}
