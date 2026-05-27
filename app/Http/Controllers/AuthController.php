<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:trainer,participant'],
            'bio' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'bio' => $data['bio'] ?? null,
            'phone' => $data['phone'] ?? null,
            'contact_email' => $data['contact_email'] ?? null,
        ]);

        $token = auth('api')->login($user);

        return response()->json([
            'message' => 'User wurde registriert.',
            'user' => $user,
            'token' => $token,
            'token_type' => 'bearer',
        ], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!$token = auth('api')->attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => ['Die Login-Daten sind ungültig.'],
            ]);
        }

        return response()->json([
            'message' => 'Login erfolgreich.',
            'user' => auth('api')->user(),
            'token' => $token,
            'token_type' => 'bearer',
        ]);
    }

    public function me()
    {
        return response()->json([
            'user' => auth('api')->user(),
        ]);
    }

    public function logout()
    {
        auth('api')->logout();

        return response()->json([
            'message' => 'Logout erfolgreich.',
        ]);
    }
}
