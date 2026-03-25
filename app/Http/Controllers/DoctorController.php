<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(){
       return Doctor::all();
    }
    public function store(Request $request){
        $request->validate([
            'license_number',
            'spacialization',
            'user_id'
        ]);
 $doctor=Doctor::create([
    'license_number'=>$request->license_number,
    'spacilization'=>$request->spacilization,
    'user_id'=>$request->user_id
   ]);
   return response()->json($doctor);
    }
       public function update(Request $request,$id){
        $request->validate([
            'license_number',
            'spacialization',
            'user_id'
        ]);
 $doctor=Doctor::where('id',$id)->update([
    'license_number'=>$request->license_number,
    'spacilization'=>$request->spacilization,
    'user_id'=>$request->user_id
   ]);
   return response()->json($doctor);
    }
    public function show($id){
       return Doctor::find($id);
    }
    public function delete($id){
        Doctor::delete($id);
        return response()->json(['message'=>'Doctor deleted successfully']);
    }
}
