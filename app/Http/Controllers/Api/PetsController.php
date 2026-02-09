<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pets;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PetsController extends Controller
{
    public function index()
    {
        $pets = Pets::with(['species', 'breed'])->get();
        
        $pets->transform(function ($pet) {
            $pet->image = $pet->image ? asset('storage/' . $pet->image) : null;
            return $pet;
        });

        return response()->json([
            'status' => 'success',
            'data' => $pets
        ]);
    }

    public function store(Request $request)
    {
        // Custom validation
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'species_id' => 'required|exists:species,id',
            'breed_id' => 'required|exists:breeds,id',
            'gender' => 'required|in:jantan,betina',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $imagePath = $request->hasFile('image') 
            ? $request->file('image')->store('pets', 'public') 
            : null;

        $pet = Pets::create(array_merge(
            $request->except('image'),
            ['image' => $imagePath, 'status' => 'tersedia']
        ));

        return response()->json(['message' => 'Hewan berhasil didaftarkan', 'data' => $pet], 201);
    }

    public function show($id)
    {
        $pet = Pets::with(['species', 'breed'])->find($id);

        if (!$pet) {
            return response()->json(['message' => 'Anabul tidak ditemukan'], 404);
        }

        $pet->image = $pet->image ? asset('storage/' . $pet->image) : null;

        return response()->json(['status' => 'success', 'data' => $pet]);
    }

    public function update(Request $request, $id)
    {
        $pet = Pets::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'species_id' => 'required|exists:species,id',
            'breed_id' => 'required|exists:breeds,id',
            'gender' => 'required|in:jantan,betina',
            'age' => 'required|numeric',
            'status' => 'required|in:tersedia,proses,teradopsi',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->except(['image', '_method']);

        if ($request->hasFile('image')) {
            if ($pet->image) {
                Storage::disk('public')->delete($pet->image);
            }
            $data['image'] = $request->file('image')->store('pets', 'public');
        }

        $pet->update($data);

        return response()->json([
            'message' => 'Data anabul berhasil diperbarui',
            'data' => $pet
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $pet = Pets::find($id);

        if (!$pet) {
            return response()->json(['message' => 'Anabul tidak ditemukan'], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:tersedia,proses,teradopsi'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $pet->update([
            'status' => $request->status
        ]);

        return response()->json([
            'message' => 'Status hewan berhasil diperbarui menjadi ' . $request->status,
            'data' => $pet
        ]);
    }

    public function destroy(Request $request, $id)
    {

        $pet = Pets::findOrFail($id);
        $pet->delete();

        return response()->json(['message' => 'Data hewan berhasil dihapus']);
    }
}