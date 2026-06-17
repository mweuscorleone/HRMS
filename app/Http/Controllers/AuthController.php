<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    //user's login

    public function login(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        if(!$token = Auth::guard('api')->attempt($request->only('email', 'password'))){
            return response()->json([
                'status'  => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        return response()->json([
            'status' => true,
            'message' => 'login successfully!',
            'token'   => $token,
            'expire in' => Carbon::now()->addMinutes(auth('api')->factory()->getTTL())->diffForHumans()
        ], 200);
    }

    //user's logout

    public function logout(Request $request){

        auth('api')->logout();


        return response()->json([
            'status'  => true,
            'message' => 'logout successfully!'
        ], 200);
    }


    //request token 

    public function requestToken(Request $request){
        $request->validate([
            'email'  => 'required|email|exists:users,email'
        ],
        [
            'email.exists' => 'email address do not exist, please try again'
        ]);
        $plainToken = Str::random(50);

        $hashedToken = hash('sha256', $plainToken);

       $data =  DB::table('password_reset_tokens')->updateOrInsert([
                'email'  => $request->email
        ],
        [
            'token'   => $hashedToken,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        $resetData = DB::table('password_reset_tokens')->where('id', $data->id)->where('email', $data->email)->first();

        return response()->json([
            'status' => true,
            'message' => 'Token Generated successfully!',
            'token'   => $plainToken,
            'token will expire after' => Carbon::parse($resetData->created_at)->addMinutes(6)->diffForHumans()
        ], 201);
    }


    //reset password

    public function passwordReset(Request $request){
        $request->validate([
            'email'  => 'required|email|exists:users,email',
            'password' => 'required|string|min:4',
            'token'  => 'required|string'
        ],
        [
            'email.exists'  => 'user\'s email do not exist please try again'
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if(!$record){
            return response()->json([
                'status' => false,
                'message' => 'provided email has no any password reset token, please generate'
            ], 400);
        }

        $expired  = Carbon::parse($record->created_at)->addMinutes(6)->isPast();


        if($expired){
            return response()->json([
                'status' => false,
                'message' => 'Token has expired please request again'
            ], 401);
        }


        $plainToken = $request->token;
        $hashedToken = hash('sha256', $plainToken);


        if(!hash_equals($record->token, $hashedToken)){
            return response()->json([
                'status'  => false,
                'message' => 'Invalid Token please try again'
            ], 401);
        }

        $user = DB::table('users')->where('email', $record->email)->first();

        DB::table('users')->where('email', $user->email)->update([
                'password'  => bcrypt($request->password),
                'updated_at'  => now()
        ]);

        DB::table('password_reset_tokens')->where('email', $user->email)->delete();

        return response()->json([
            'status'  => true,
            'message' => 'user\'s password changed successfully!'
        ], 200);
    }
}
