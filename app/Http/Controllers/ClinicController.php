<?php

namespace App\Http\Controllers;

use App\Models\Clinic;
use Illuminate\Http\Request;

class ClinicController extends Controller
{
    public function index(){
         $clinics=Clinic::all();
         return response()->json($clinics);
    }
    public function show($id){
        $clinic =Clinic::find($id);
        return response()->json($clinic);
    }
    public function store(Request $request){
          $request->validate([
            'name'=>'required',
            'email'=>'required',
            'phone'=>'required',
            'address'=>'required'
          ]);
       $user= Clinic::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'address'=>$request->address
        ]);
        return response()->json($user);
    }
    public function delete($id){
           Clinic::delete($id);
           return response()->json(['message'=>'clinic deleted successfully']);
    }
}
