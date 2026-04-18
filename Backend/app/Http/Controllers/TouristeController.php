<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Touriste;
class TouristeController extends Controller
{
    public function index()
    {
        return Touriste::with('user')->get();
    }
}
