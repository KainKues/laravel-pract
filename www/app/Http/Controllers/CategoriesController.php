<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categories;

use App\Http\Requests\StoreCategoriesRequest;
use App\Http\Requests\UpdateCategoriesRequest;

class CategoriesController extends Controller
{
    public function index()
    {
        $categories = Categories::all();
        return response()->json($categories);
    }

    public function store(StoreCategoriesRequest $request)
    {
        $validated = $request->validated();
        $category = Categories::create($validated);
        return response()->json($category);
    }

    public function show(string $id)
    {
        $category = Categories::findOrFail($id);
        return response()->json($category);
    }
  
    public function update(UpdateCategoriesRequest $request, string $id)
    {
        $validated = $request->validated();
        $category = Categories::findOrFail($id);
        $category->update($validated);
        return response()->json($category);
    }

    public function destroy(string $id)
    {
        $category=Categories::findOrFail($id);
        $category->delete();
        return response()->json([
            'message' => 'Категория успешно удалена'
        ]);
    }
}
