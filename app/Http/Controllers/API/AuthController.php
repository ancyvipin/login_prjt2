<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request) 
    {
        $validator = Validator::make($request->all(), [
            "name" =>"required",
            "email" =>"required",
            "password"=> "required",
            "confirm"=>"required|same:password",
        ]);
        if ($validator->fails()) {
            return response()->json([
                "status"=>0,
                "message"=> "validation error",
                "data"=>$validator->errors()->all()
            ]);
        }
       
    $user = User::create ([
        "name"=> $request->name,
        "email"=> $request->email,
        "password"=>bcrypt( $request->password)    
    ]);
    $response=[];

    $response['token'] = $user->createToken("MyApp")->accessToken;
    $response['name'] = $user->name;
    $response['email'] = $user->email;
     return response()->json([
            "status"=> 1,
            "message"=> "user registered sucessfully",
            "data"=>$response
            ]);
    }
   

public function login(Request $request)
{
    if (Auth::attempt(["email" => $request->email, "password" => $request->password])) {
        $user = Auth::user();

        $token = $user->createToken('MyApp')->accessToken;

        $response = [
            'token' => $token,
            'name' => $user->name,
            'email' => $user->email,
        ];

        return response()->json([
            "status" => 1,
            "message" => "User authenticated successfully.",
            "data" => $response
        ]);
    }

    return response()->json([
        "status" => 0,
        "message" => "Invalid credentials",
        "data" => null
    ]);
}





}


