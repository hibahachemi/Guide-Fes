<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;

class GuideController extends Controller
{
    public function index()
    {
        return Utilisateur::where('role','guide')->with('guide')->get();
    }
}
