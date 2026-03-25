<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(){
        return Patient::all();
    }
    public function show($id){
        return Patient::find($id);
        
    }
    public function store(Request $request){
        $request->validate([
            'address'=>'required',
            'gender'=>'required',
            'date_of_birth'=>'required',
            'user_id'=>'required'

        ]);
       $patient= Patient::create([
            'address'=>$request->address,
            'geneder'=>$request->gender,
            'date_of_birth'=>$request->date_of_birth,
            'user_id'=>$request->user_id
        ]);
        return response()->json($patient);
    }
     public function update(Request $request,$id){
        $request->validate([
            'address'=>'required',
            'gender'=>'required',
            'date_of_birth'=>'required',
            'user_id'=>'required'

        ]);
       $patient= Patient::where('id',$id)->update([
            'address'=>$request->address,
            'geneder'=>$request->gender,
            'date_of_birth'=>$request->date_of_birth,
            'user_id'=>$request->user_id
        ]);
        return response()->json($patient);
    }
    public function delete($id){
        Patient::delete($id);
        return response()->json(['message'=>'patient delted succesfully']);
    }
}
