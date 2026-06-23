<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json(Product::paginate(15));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product' => 'required|string|max:255',
            'description' => 'nullable|string',
            'brand' => 'required|string|max:100',
            'cost' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'um' => 'required|string|max:20',
            'stock' => 'required|integer|min:0',
        ]);

        $product = Product::create($data);
        return response()->json($product, 201);
    }

    public function show(Product $product)
    {
        return response()->json($product);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'product' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'brand' => 'sometimes|string|max:100',
            'cost' => 'sometimes|numeric|min:0',
            'price' => 'sometimes|numeric|min:0',
            'um' => 'sometimes|string|max:20',
            'stock' => 'sometimes|integer|min:0',
        ]);

        $product->update($data);
        return response()->json($product);
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(['message' => 'Producto eliminado']);
    }
}
