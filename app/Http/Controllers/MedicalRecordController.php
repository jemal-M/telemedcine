<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    public function index(){
        return MedicalRecord::all();
    }
    public function show($id){
        return MedicalRecord::find($id);
    }
    public function store(Request $request){
        $request->validate([
            'treatment'=>'required',
            'diagnosis'=>'required',
            'doctor_id'=>'required',
            'patient_id'=>'required'
        ]);
    $medicalrecord=MedicalRecord::create([
        'treatment'=>$request->treatment,
        'diagnosis'=>$request->diagnosis,
        'doctor_id' =>$request->docto_id,
        'patient_id'=>$request->patient_id
                   ]);
                   return response()->json($medicalrecord);
    }
    public function update(Request $request,$id){
        $request->validate([
            'treatment'=>'required',
            'diagnosis'=>'required',
            'doctor_id'=>'required',
            'patient_id'=>'required'
        ]);
    $medicalrecord=MedicalRecord::where('id',$id)->update([
        'treatment'=>$request->treatment,
        'diagnosis'=>$request->diagnosis,
        'doctor_id' =>$request->docto_id,
        'patient_id'=>$request->patient_id
                   ]);
                   return response()->json($medicalrecord);
    }
    public function delete($id){
        MedicalRecord::delete($id);
        return response()->json(['message'=>'medical record deleted successfully']);
    }
}
