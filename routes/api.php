<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ClinicController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\LabResultController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\PrescriptionItemController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VitalSignController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
   

})->middleware('auth:sanctum');

Route::middleware('auth:sanctum',function (Request $request){
    Route::prefix('/v1')->group(function () {
 // users
    Route::get('/users',[UserController::class,'index']);
    Route::post('/posts',[UserController::class,'store']);
    Route::put('/posts/:id',[UserController::class,'update']);
    Route::delete('/posts/:id',[UserController::class,'delete']);
    Route::get('/posts/:id',[UserController::class,'show']);

    // clinic
    Route::get('/clinics',[ClinicController::class,'index']);
    Route::post('/clinics',[ClinicController::class,'store']);
    Route::put('/clinics/:id',[ClinicController::class,'update']);
    Route::get('/clinics/:id',[ClinicController::class,'show']);
    Route::delete('/clinics/:id',ClinicController::class,'delete');

    // appointments
    Route::get('/appointments',[AppointmentController::class,'index']);
    Route::post('/appointments',[AppointmentController::class,'store']);
    Route::put('/appointments/:id',AppointmentController::class,'update');
    Route::get('/appointments/:id',AppointmentController::class,'show');
    Route::delete('/appointments/:id',AppointmentController::class,'delete');

    // consultation
    Route::get('/consultations',[ConsultationController::class,'index']);
    Route::post('/consultations',[ConsultationController::class,'store']);
    Route::put('/consultations/:id',[ConsultationController::class,'update']);
    Route::delete('/consultations/:id',[ConsultationController::class,'delete']);
    Route::get('/consultations/:id',[ConsultationController::class,'show']);
//    doctors
 Route::get('/doctors',[DoctorController::class,'index']);
 Route::post('/doctors',[DoctorController::class,'store']);
 Route::put('/doctors/:id',[DoctorController::class,'update']);
 Route::get('/doctors/:id',[DoctorController::class,'show']);
 Route::delete('/doctors/:id',[DoctorController::class,'delete']);

//  lab result
Route::get('/labreslts',[LabResultController::class,'index']);
Route::post('/labreslts',[LabResultController::class,'store']);
Route::get('/labreslts/:id',[LabResultController::class,'show']);
Route::put('/labreslts/:id',[LabResultController::class,'update']);
Route::delete('/labreslts/:id',[LabResultController::class,'delete']);

// lab test
Route::get('/labtest',[LabResultController::class,'index']);
Route::post('/labtest',[LabResultController::class,'store']);
Route::put('/labtest/:id',[LabResultController::class,'update']);
Route::delete('/labtest/:id',[LabResultController::class,'delete']);
Route::get('/labtest/:id',[LabResultController::class,'show']);

// medical record
Route::get('/medical_records',[MedicalRecordController::class,'index']);
Route::post('/medical_records',[MedicalRecordController::class,'store']);
Route::get('/medical_records/:id',[MedicalRecordController::class,'show']);
Route::put('/medical_records/:id',[MedicalRecordController::class,'update']);
Route::delete('/medical_records/:id',[MedicalRecordController::class,'delete']);

// patient
Route::get('/patients',[PatientController::class,'index']);
Route::post('/patients',[PatientController::class,'store']);
Route::get('/patients/:id',[PatientController::class,'show']);
Route::put('/patients/:id',[PatientController::class,'update']);
Route::delete('/patients/:id',[PatientController::class,'delete']);

// prescription
Route::get('/prescriptions',[PrescriptionController::class,'index']);
Route::post('/prescriptions',[PrescriptionController::class,'store']);
Route::get('/prescriptions/:id',[PrescriptionController::class,'show']);
Route::delete('/prescriptions/:id',[PrescriptionController::class,'delete']);
Route::put('/prescriptions/:id',[PrescriptionController::class,'update']);

// prescription item
Route::get('/prescription_items',[PrescriptionItemController::class,'index']);
Route::post('/prescription_items',[PrescriptionItemController::class,'store']);
Route::put('/prescription_items/:id',[PrescriptionItemController::class,'update']);
Route::get('/prescription_items/:id',[PrescriptionItemController::class,'show']);
Route::get('/prescription_items/:id',[PrescriptionItemController::class,'show']);

// vital signs
Route::get('/vital_signs',[VitalSignController::class,'index']);
Route::post('/vital_signs',[VitalSignController::class,'store']);
Route::put('/vital_signs/:id',[VitalSignController::class,'update']);
Route::get('/vital_signs/:id',[VitalSignController::class,'show']);
Route::delete('/vital_signs/:id',[VitalSignController::class,'delete']);
    }); // close group
}); // close middleware