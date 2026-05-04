<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoriesContorller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
    }

   
    public function create()
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug'
        ]);
        
    }

    public function store(Request $request)
    {
       
    }

    public function show(string $id)
    {
        
    }
  
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
        'name' => 'required|string|max:255',
        'slug' => "required|string|max:255|unique:categories,slug,$id"
    ]);
        $category = Category::findOrFail($id);
        $category->update($validated);
        return response()->json($category);
    }

    public function destroy(string $id)
    {
        $category->delete();
    }
}
