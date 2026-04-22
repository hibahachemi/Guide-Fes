<?php
namespace App\Http\Controllers;
use App\Models\Guide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class GuideController extends Controller
{
    public function index()
    {
        return response()->json(
            Guide::with('utilisateur')->get()
        );
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'utilisateur_id' => 'required',
            'nom' => 'required',
            'prenom' => 'required',
            'telephone' => 'required',
            'diplome' => 'required',
            'etude' => 'required',
            'ville' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }
        $guide = Guide::create([
            'utilisateur_id' => $request->utilisateur_id,
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'telephone' => $request->telephone,
            'diplome' => $request->diplome,
            'etude' => $request->etude,
            'ville' => $request->ville,
        ]);
        return response()->json([
            'message' => 'Candidature envoyée avec succès',
            'data' => $guide
        ], 201);
    }
    public function show($id)
    {
        $guide = Guide::with('utilisateur')->find($id);

        if (!$guide) {
            return response()->json([
                'message' => 'Guide introuvable'
            ], 404);
        }
        return response()->json($guide);
    }
    public function destroy($id)
    {
        $guide = Guide::find($id);

        if (!$guide) {
            return response()->json([
                'message' => 'Guide introuvable'
            ], 404);
        }

        $guide->delete();
        return response()->json([
            'message' => 'Guide supprimé avec succès'
        ]);}}