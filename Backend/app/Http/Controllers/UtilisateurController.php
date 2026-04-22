<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UtilisateurController extends Controller
{
    public function index(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Accès refusé'], 403);
        }
        return response()->json(Utilisateur::all());
    }
    public function profile(Request $request)
    {
        return response()->json($request->user());
    }
    public function show(Request $request, $id)
    {
        $user = Utilisateur::findOrFail($id);

        if ($request->user()->id !== $user->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Accès refusé'], 403);
        }

        return response()->json($user);
    }
    public function update(Request $request, $id)
    {
        $user = Utilisateur::findOrFail($id);

        if ($request->user()->id !== $user->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Accès refusé'], 403);
        }

        $request->validate([
            'email' => 'nullable|email|unique:utilisateurs,email,' . $id,
            'password' => 'nullable|min:6',
        ]);
        $user->update([
            'email' => $request->email ?? $user->email,
            'password' => $request->password
                ? Hash::make($request->password)
                : $user->password,
        ]);
        return response()->json($user);
    }
    public function destroy(Request $request, $id)
    {
        $user = Utilisateur::findOrFail($id);

        if ($request->user()->id !== $user->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Accès refusé'], 403);
        }
        $user->delete();
        return response()->json(['message' => 'Utilisateur supprimé']);
    }}