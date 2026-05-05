<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;

use App\Http\Requests\StoreProductsRequest;
use App\Http\Requests\UpdateProductsRequest;

class ProductsController extends Controller
{
 
    public function index()
    {
        $products = Products::all();
        return response()->json($products);
    }

    public function store(StoreProductsRequest $request)
    {
        $validated = $request->validated();
        $product = Products::create($validated);
        return response()->json($product);
    }

    public function show(string $id)
    {
        $product = Products::findOrFail($id);
        return response()->json($product);
    }

    public function update(UpdateProductsRequest $request, string $id)
    {
        $validated = $request->validated();
        $product = Products::findOrFail($id);
        $product->update($validated);
        return response()->json($product);
    }

    public function destroy(string $id)
    {
        $product = Products::findOrFail($id);
        $product->delete();
        return response()->json([
            'message' => 'Продукт успешно удален'
        ]);
    }
}
