<?php

namespace App\Http\Controllers;

use App\Models\Movement;
use App\Models\Product;
use App\Models\MovementType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class MovementController extends Controller
{
    public function index()
    {
        // Cargamos las relaciones optimizadas (Eager Loading)
        return response()->json(Movement::with(['product', 'movementType'])->paginate(30));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'qty' => 'required|integer|min:1',
            'product_id' => 'required|exists:products,id',
            'movement_type_id' => 'required|exists:movement_types,id',
        ]);

        // Iniciar transacción de base de datos para la actualización atómica
        $movement = DB::transaction(function () use ($data) {
            // 1. Asignar automáticamente el usuario autenticado por JWT
            $data['user'] = Auth::user()->user; 

            // 2. Crear el registro del movimiento
            $movement = Movement::create($data);

            // 3. Buscar el factor del tipo de movimiento (1 o -1)
            $type = MovementType::find($data['movement_type_id']);
            $variation = $data['qty'] * $type->factor;

            // 4. Actualizar el stock directo en la tabla de productos
            $product = Product::find($data['product_id']);
            $product->increment('stock', $variation);

            return $movement;
        });

        return response()->json($movement->load(['product', 'movementType']), 201);
    }

    public function show(Movement $movement)
    {
        return response()->json($movement->load(['product', 'movementType']));
    }
}
