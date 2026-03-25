<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function index(){
        return Prescription::all();
    }
    public function show($id){
        return Prescription::find($id);
    }
    public function store(Request $request){
        $request->validate([
            'qr_code'=>'required',
            'medical_record_id'=>'required'
        ]);
      $prescription=  Prescription::create([
            'qr_code'=>$request->qr_code,
            'medical_record_id'=>$request->medical_record_id
        ]);
        return response()->json($prescription);
    }

      public function update(Request $request,$id){
        $request->validate([
            'qr_code'=>'required',
            'medical_record_id'=>'required'
        ]);
      $prescription=  Prescription::where('id',$id)->update([
            'qr_code'=>$request->qr_code,
            'medical_record_id'=>$request->medical_record_id
        ]);
        return response()->json($prescription);
    }
    public function delete($id){
        Prescription::delete($id);
        return response()->json(['message'=>'prescription deleted successfully']);
    }
}
