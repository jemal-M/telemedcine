<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class Authcontroller extends Controller
{
    public function login(Request $request){
        $request->validate([
            'email'=>'required',
            'password'=>'required'
        ]);
    $user=User::where('email',$request->email)->first();
    if(!$user){
        return response()->json(["message'=>'user Does't exist"]);
    }
    if(Hash::check($user->password, $request->password)){
     $token=$user->createPlainTextToken;
     return response()->json([$user,$token]);
    }
    else {
        return response()->json(['error','invalid credentials']);
    }
    }

    public function logout(Request $request){
         
    }
}
