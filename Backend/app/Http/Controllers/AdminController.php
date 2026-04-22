<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Utilisateur;

class AdminController extends Controller
{
    //  Dashboard admin
    public function dashboard()
    {
        return response()->json([
            'total_users' => Utilisateur::count(),
            'total_guides' => Utilisateur::where('role','guide')->count(),
            'total_touristes' =>Utilisateur::where('role','touriste')->count(),
            'total_reservations' => Reservation::count(),
        ]);
    }

    //  voir tous les users
    public function users()
    {
        return Utilisateur::all();
    }

    //  supprimer user
    public function deleteUser($id)
    {
        $user = Utilisateur::findOrFail($id);
        $user->delete();

        return response()->json(['message'=>'User supprimé']);
    }

    // supprimer guide
    public function deleteGuide($id)
    {
        $guide = Utilisateur::where('role','guide')->findOrFail($id);
        $guide->delete();

        return response()->json(['message'=>'Guide supprimé']);
    }

    // voir toutes les réservations
    public function reservations()
    {
        return Reservation::with(['guide','touriste'])->get();
    }
}