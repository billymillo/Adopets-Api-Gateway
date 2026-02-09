<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Breed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BreedController extends Controller
{
    public function index()
    {
        $breeds = Breed::with('species')->get();
        return response()->json([
            'status' => 'success', 
            'data' => $breeds
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'species_id' => 'required|exists:species,id',
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $breed = Breed::create($request->all());
        return response()->json([
            'message' => 'Ras berhasil dibuat', 
            'data' => $breed
        ], 201);
    }

    public function show($id)
    {
        $breed = Breed::with('species')->find($id);
        if (!$breed) return response()->json([
            'message' => 'Not Found'
        ], 404);

        return response()->json(['data' => $breed]);
    }

    public function update(Request $request, $id)
    {
        $breed = Breed::findOrFail($id);
        $breed->update($request->all());

        return response()->json([
            'message' => 'Ras berhasil diupdate', 
            'data' => $breed
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $breed = Breed::findOrFail($id);
        $breed->delete();

        return response()->json([
            'message' => 'Ras berhasil dihapus'
        ]);
    }
}