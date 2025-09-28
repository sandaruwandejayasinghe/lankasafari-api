<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Handle a new user registration.
     * This is our main "chef" function for creating users.
     */
    public function register(Request $request)
    {
        // Step 1: Validate the incoming data (the "order slip")
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'phone_number' => 'nullable|string|max:20',
        ]);

        // If validation fails, send back an error
        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        // Step 2: If validation is successful, create the user ("cook the dish")
        $user = User::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Hash the password for security!
            'phone_number' => $request->phone_number,
            'role' => 'TOURIST', // Default role for public registration
            'account_status' => 'ACTIVE', // Set a default status
        ]);

        // Step 3: Send back a success response ("serve the dish")
        return response()->json([
            'message' => 'User registered successfully!',
            'user' => $user
        ], 201);
    }
}

