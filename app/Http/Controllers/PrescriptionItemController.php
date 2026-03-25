<?php

namespace App\Http\Controllers;

use App\Models\PrescriptionItem;
use Illuminate\Http\Request;

class PrescriptionItemController extends Controller
{
    public function index(){
        return PrescriptionItem::all();
    }
    public function show($id){
        return PrescriptionItem::find($id);
    }
    public function store(Request $request){
           $request->validate([
             'prescription_id'=>'required',
        'medicine_name'=>'required',
        'dosage'=>'required',
        'frequency'=>'required',
        'duration_days'=>'required'
           ]);
    $prescriptionItem=PrescriptionItem::create([
         'prescription_id'=>$request->prescription_id,
        'medicine_name'=>$request->medicine_name,
        'dosage'=>$request->dosage,
        'frequency'=>$request->frequency,
        'duration_days'=>$request->duration_days
    ]);
    return response()->json($prescriptionItem);
    }
      public function update(Request $request,$id){
           $request->validate([
             'prescription_id'=>'required',
        'medicine_name'=>'required',
        'dosage'=>'required',
        'frequency'=>'required',
        'duration_days'=>'required'
           ]);
    $prescriptionItem=PrescriptionItem::where('id',$id)->update([
         'prescription_id'=>$request->prescription_id,
        'medicine_name'=>$request->medicine_name,
        'dosage'=>$request->dosage,
        'frequency'=>$request->frequency,
        'duration_days'=>$request->duration_days
    ]);
    return response()->json($prescriptionItem);
    }
  public function delete($id){
    PrescriptionItem::delete($id);
    return response()->json(['message'=>'prescription item deleted successfully']);
  }
}
