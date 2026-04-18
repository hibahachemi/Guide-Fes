<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
class ReservationController extends Controller
{
    public function store(Request $request)
    {
        return Reservation::create($request->all());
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
