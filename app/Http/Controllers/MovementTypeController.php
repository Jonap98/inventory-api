<?php

namespace App\Http\Controllers;

use App\Models\MovementType;
use Illuminate\Http\Request;

class MovementTypeController extends Controller
{
    public function index()
    {
        return response()->json(MovementType::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|integer|unique:movement_types,code',
            'name' => 'required|string|max:100',
            'factor' => 'required|in:1,-1',
        ]);

        $type = MovementType::create($data);
        return response()->json($type, 201);
    }

    public function show(MovementType $movementType)
    {
        return response()->json($movementType);
    }

    public function update(Request $request, MovementType $movementType)
    {
        $data = $request->validate([
            'code' => 'sometimes|integer|unique:movement_types,code,' . $movementType->id,
            'name' => 'sometimes|string|max:100',
            'factor' => 'sometimes|in:1,-1',
        ]);

        $movementType->update($data);
        return response()->json($movementType);
    }

    public function destroy(MovementType $movementType)
    {
        $movementType->delete();
        return response()->json(['message' => 'Tipo de movimiento eliminado']);
    }
}
