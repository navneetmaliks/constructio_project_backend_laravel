<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthenticationController extends Controller
{
    /**
     * Handle user authentication.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function authenticate(Request $request)
    {
        $validatedData =Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);
        if ($validatedData->fails()) {
            return response()->json(['status'=>'false','errors' => $validatedData->errors()], 422);
        }
        // Logic for user authenticationenticate using laravel api
        $credentils=[
            'email' => $request->input('email'),
        'password' => $request->input('password')
        ];
        if(!Auth::attempt($credentils)) {
            return response()->json(['status'=>'false','message' => 'Either username or email incorrect'], 401);
        }else{
            $user = User::find(Auth::id());
            $token = $user->createToken('token')->plainTextToken;
            return response()->json(['status'=>'true','message' => 'User authenticated successfully','token'=>$token,'id'=>Auth::User()->id,'name'=>Auth::User()->name,'email'=>Auth::User()->email], 200);
        }
        // This could include validating credentials, generating tokens, etc.
        //echo "User authentication logic goes here.";
    }

    public function register(Request $request)
    {
        $validatedData =Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);
        if ($validatedData->fails()) {
            return response()->json(['status'=>'false','errors' => $validatedData->errors()], 422);
        }
        $user = new User();
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->password = bcrypt($request->input('password'));
        if($user->save()){
            return response()->json(['status'=>'true','message' => 'User registered successfully'], 200);
        }else{
            return response()->json(['status'=>'false','message' => 'Failed to register user'], 500);
        }
    }   
    public function logout()
    {
        $user = User::find(Auth::id());
        if ($user) {
            $user->tokens()->delete();
            return response()->json(['status'=>'true','message' => 'User logged out successfully'], 200);
        }
        return response()->json(['status'=>'false','message' => 'User not authenticated'], 401);
    }
}
