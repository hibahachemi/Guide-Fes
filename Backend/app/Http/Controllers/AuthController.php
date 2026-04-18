<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * =========================
     * REGISTER
     * =========================
     */
    public function register(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:utilisateurs,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,guide,touriste',
        ]);

        $user = Utilisateur::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,

            // optional fields
            'nom' => null,
            'prenom' => null,
            'telephone' => null,
            'ville' => null,
        ]);

        return response()->json([
            'message' => 'Utilisateur créé avec succès',
            'user' => $user
        ], 201);
    }

    /**
     * =========================
     * LOGIN (Sanctum)
     * =========================
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // check user
        $user = Utilisateur::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Email ou mot de passe incorrect'
            ], 401);
        }

        // 🔥 Sanctum token
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'Login réussi',
            'user' => $user,
            'token' => $token
        ]);
    }

    /**
     * =========================
     * LOGOUT
     * =========================
     */
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Déconnexion réussie'
        ]);
    }

    /**
     * =========================
     * CURRENT USER
     * =========================
     */
    public function me(Request $request)
    {
        return response()->json($request->user());
    }
}