<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function test(){
        return response()->json([
            'message' => 'Test successful'
        ]);
    }

    public function register (Request $request){

        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            // 'role' => 'required|in:buyer,seller'
        ]);

        
        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            // 'role' => $request->role
        ]);

         // Create token
        $token = $user->createToken('api-token')->plainTextToken;

         // Return response
        return response()->json([
            'user' => $user,
            'token' => $token
        ], 201);



    }

       public function login(Request $request)
    {
          // ✅ Validate input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        $user = User::where('email', $request->email)->first();

          if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid login'], 401);
        }

          $token = $user->createToken('api-token')->plainTextToken;

        return response()->json(['password' => $user->password, 'user' => $user, 'token' => $token]);


    }
}
