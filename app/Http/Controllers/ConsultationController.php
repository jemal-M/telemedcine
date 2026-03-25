<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index(){
       $consulations= Consultation::all();
       return response()->json($consulations);
    }
    public function show($id){
        return Consultation::find($id);
    }
    public function store(Request $request){
        $request->validate([
             'vedio_session_id'=>'required',
             'notes'=>'required',
             'appointment_id'=>'required'
        ]);
        $consulation=Consultation::create([
            'appointment_id'=>$request->appointment_id,
            'notes'=>$request->nots,
            'vedio_session_id'=>$request->vedio_session_idz
        ]);
        return response()->json($consulation);
    }
    public function update(Request $request,$id){
          $request->validate([
             'vedio_session_id'=>'required',
             'notes'=>'required',
             'appointment_id'=>'required'
        ]);
        $consulation=Consultation::where('id',$id)->update([
            'appointment_id'=>$request->appointment_id,
            'notes'=>$request->nots,
            'vedio_session_id'=>$request->vedio_session_idz
        ]);
        return response()->json($consulation);

    }
    public function delete($id){
        Consultation::delete($id);
        return response()->json(['message'=>'consultation deleted successfully']);
    }
}
