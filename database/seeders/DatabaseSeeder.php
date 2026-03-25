<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
     $clinic1=Clinic::create([
          'name'=>'addis health',
          'email'=>'info@addisclinic.com',
          'phone'=>'09876543',
          'address'=>'Addis Abeba'
     ]);
    $clinic2=Clinic::create([
          'name'=>'ethio care',
          'email'=>'info@ethiocare.com',
          'phone'=>'03456787654',
          'address'=>'Addis Abeba'
    ]);

   $adminUser= User::create([
        'name'=>'admin user',
        'email'=>'admin@tst.com',
        'password'=>Hash::make('password'),
        'role'=>'admin'
    ]);
   $doctorUser=  User::create([
        'name'=>'doctor user',
        'email'=>'doctor@tst.com',
        'password'=>Hash::make('password'),
        'role'=>'doctor'
    ]);
     $patientUser=  User::create([
        'name'=>'patient user',
        'email'=>'patient@tst.com',
        'password'=>Hash::make('password'),
        'role'=>'patient'
    ]);
    

    $doctor=Doctor::create([
             'user_id'=>$doctorUser->id,
             'specialization'=>'Cardiology',
             'license_number'=>'465767786578'


    ]);
    $patient=Patient::create([
        'user_id'=>$patientUser->id,
        'date_of_birth'=>'1998-05-15',
        'gender'=>'male',
        'address'=>'Addis Abeba'
    ]);
    $appointment=Appointment::create([
        'patient_id'=>$patient->id,
        'doctor_id'=>$doctor->id,
        'appointment_date'=>Carbon::now()->addDay(),
        'status'=>'scheduled'
        
    ]);
    $medicalRecord=MedicalRecord::create([
        'patient_id'=>$patient->id,
        'doctor_id'=>$doctor->id,
        'diagnosis'=>'Haypertension',
        'treatment'=>'Life Style Changes and medication'
    ]);

    }
}
