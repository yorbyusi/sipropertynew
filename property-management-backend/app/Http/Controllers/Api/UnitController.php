<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index()
    {
        return response()->json(Unit::all());
    }

    public function show($id)
    {
        $unit = Unit::find($id);
        if (!$unit) {
            return response()->json(['message' => 'Unit not found'], 404);
        }
        return response()->json($unit);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'type'        => 'required|string|max:100',
            'price'       => 'required|numeric|min:0',
            'status'      => 'sometimes|in:available,reserved,occupied,maintenance',
            'description' => 'nullable|string',
            'image_url'   => 'nullable|url',
        ]);

        $unit = Unit::create($validated);
        return response()->json($unit, 201);
    }

    public function update(Request $request, $id)
    {
        $unit = Unit::find($id);
        if (!$unit) {
            return response()->json(['message' => 'Unit not found'], 404);
        }
        
        $validated = $request->validate([
            'name'        => 'sometimes|string|max:255',
            'type'        => 'sometimes|string|max:100',
            'price'       => 'sometimes|numeric|min:0',
            'status'      => 'sometimes|in:available,reserved,occupied,maintenance',
            'description' => 'nullable|string',
            'image_url'   => 'nullable|url',
        ]);

        $unit->update($validated);
        return response()->json($unit);
    }

    public function destroy($id)
    {
        $unit = Unit::find($id);
        if (!$unit) {
            return response()->json(['message' => 'Unit not found'], 404);
        }
        $unit->delete();
        return response()->json(['message' => 'Unit deleted']);
    }
}
