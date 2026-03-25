<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(){
        $appointments=Appointment::all();
     return response()->json($appointments);
    }
    public function show($id){
        $appointment=Appointment::find($id);
        return response()->json($appointment);
    }
    public function store(Request $request){
         $request->validate([
            'patient_id'=>'required',
            'doctor_id'=>'required',
            'appointment_time'=>'required',
            'status'=>'required'
         ]);
       $appointment=  Appointment::create([
            'patient_id'=>$request->patient_id,
            'doctor_id'=>$request->doctor_id,
            'appointment_time'=>$request->appointment_time,
            'status'=>$request->status

         ]);
         return response()->json($appointment);
    }
       public function update(Request $request,$id){
         $request->validate([
            'patient_id'=>'required',
            'doctor_id'=>'required',
            'appointment_time'=>'required',
            'status'=>'required'
         ]);
       $appointment=  Appointment::where('id',$id)->update([
            'patient_id'=>$request->patient_id,
            'doctor_id'=>$request->doctor_id,
            'appointment_time'=>$request->appointment_time,
            'status'=>$request->status

         ]);
         return response()->json($appointment);
    }
    public function delete($id){
        Appointment::delete($id);
        return response()->json(['message'=>'appointment deleted successfully']);
    }
}
