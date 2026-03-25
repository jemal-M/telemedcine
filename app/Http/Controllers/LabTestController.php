<?php

namespace App\Http\Controllers;

use App\Models\LabTest;
use Illuminate\Http\Request;

class LabTestController extends Controller
{
    public function index(){
       return LabTest::all();
    }
    public function show($id){
        return LabTest::find($id);
    }
    public function store(Request $request){
        $request->validate([
            'status'=>'required',
            'medical_record_id'=>'required',
            'test_name'=>'required'
        ]);
      $labTest=  LabTest::create([
            'medical_record_id'=>$request->medical_record_id,
            'status'=>$request->status,
            'test_name'=>$request->test_name
        ]);
   return response()->json($labTest);
    }
     public function update(Request $request,$id){
        $request->validate([
            'status'=>'required',
            'medical_record_id'=>'required',
            'test_name'=>'required'
        ]);
      $labTest=  LabTest::where('id',$id)->update([
            'medical_record_id'=>$request->medical_record_id,
            'status'=>$request->status,
            'test_name'=>$request->test_name
        ]);
   return response()->json($labTest);
    }
    public function delete($id){
        LabTest::delete($id);
        return response()->json(['message'=>'message deleted successfully']);
    }
}
