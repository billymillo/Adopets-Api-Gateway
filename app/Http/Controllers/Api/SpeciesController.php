<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Species;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SpeciesController extends Controller
{
    public function index()
    {
        $species = Species::with('breeds')->get();
        return response()->json([
            'status' => 'success',
            'data' => $species
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|unique:species,name|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $species = Species::create($request->all());
        return response()->json([
            'message' => 'Spesies berhasil dibuat',
            'data' => $species
        ], 201);
    }

    public function show($id)
    {
        $species = Species::with('breeds')->find($id);
        if (!$species) return response()->json([
            'message' => 'Not Found'
        ], 404);
        
        return response()->json(['data' => $species]);
    }

    public function update(Request $request, $id)
    {
        $species = Species::findOrFail($id);
        $species->update($request->only('name'));

        return response()->json([
            'message' => 'Spesies berhasil diupdate',
            'data' => $species
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $species = Species::findOrFail($id);
        $species->delete();

        return response()->json([
            'message' => 'Spesies berhasil dihapus'
        ]);
    }
}