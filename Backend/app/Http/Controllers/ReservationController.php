<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'date_reservation' => 'required',
            'heure_reservation' => 'required',
            'ville' => 'required',
            'touriste_id' => 'required|exists:users,id',
            'guide_id' => 'required|exists:users,id',
        ]);

        $reservation = Reservation::create([
            'date_reservation' => $request->date_reservation,
            'heure_reservation' => $request->heure_reservation,
            'ville' => $request->ville,
            'touriste_id' => $request->touriste_id,
            'guide_id' => $request->guide_id,
        ]);

        return response()->json([
            'message' => 'Reservation created successfully',
            'reservation' => $reservation
        ]);
    }

    public function index()
    {
        return Reservation::with(['guide','touriste'])->get();
    }

    public function destroy($id)
    {
        Reservation::findOrFail($id)->delete();
        return response()->json(['message'=>'supprimé']);
    }
}
