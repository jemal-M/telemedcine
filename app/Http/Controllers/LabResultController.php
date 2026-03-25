<?php

namespace App\Http\Controllers;

use App\Models\LabResult;
use Illuminate\Http\Request;

class LabResultController extends Controller
{
    public function index(){
        return LabResult::all();
    }
    public function show($id){
        return LabResult::find($id);
    }
    public function store(Request $request){
        $request->validate([
            'result'=>'required',
            'lab_test_id'=>'required'
        ]);
      $labResult=  LabResult::create([
            'result'=>$request->result,
            'lab_test_id'=>$request->lab_test_id
        ]);

        return response()->json($labResult);
    }
    public function update(Request $request,$id){
          $request->validate([
            'result'=>'required',
            'lab_test_id'=>'required'
        ]);
      $labResult=  LabResult::where('id',$id)->update([
            'result'=>$request->result,
            'lab_test_id'=>$request->lab_test_id
        ]);

        return response()->json($labResult);
    }
    public function delete($id){
          LabResult::delete($id);
          return response()->json(['message'=>'labar result deleted successfully']);
    }
}
