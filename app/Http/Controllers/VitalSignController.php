<?php

namespace App\Http\Controllers;

use App\Models\VitalSign;
use Illuminate\Http\Request;

class VitalSignController extends Controller
{
    public function index(){
        return VitalSign::all();
    }
    public function show($id){
          return VitalSign::find($id);

    }
    public function store(Request $request){
         $request->validate([
            'patient_id'=>'required',
        'temprature'=>'required',
        'heart_rate'=>'required',
        'blood_pressure'=>'required',
        'glucose_level'=>'required',
        'recorded_at'=>'required'
         ]);
        $vitalSign= VitalSign::create([
             'patient_id'=>$request->patient_id,
        'temprature'=>$request->temprature,
        'heart_rate'=>$request->heart_rate,
        'blood_pressure'=>$request->blood_pressure,
        'glucose_level'=>$request->glucose_level,
        'recorded_at'=>$request->recorded_at
         ]);

         return response()->json($vitalSign);
    }

     public function update(Request $request,$id){
         $request->validate([
            'patient_id'=>'required',
        'temprature'=>'required',
        'heart_rate'=>'required',
        'blood_pressure'=>'required',
        'glucose_level'=>'required',
        'recorded_at'=>'required'
         ]);
        $vitalSign= VitalSign::where('id',$id)->update([
             'patient_id'=>$request->patient_id,
        'temprature'=>$request->temprature,
        'heart_rate'=>$request->heart_rate,
        'blood_pressure'=>$request->blood_pressure,
        'glucose_level'=>$request->glucose_level,
        'recorded_at'=>$request->recorded_at
         ]);

         return response()->json($vitalSign);
    }

    public function delete($id){
        VitalSign::delete($id);
        return response()->json(['message'=>'vital sign deleted successfully']);
    }
}
