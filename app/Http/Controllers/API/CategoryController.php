<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CategoryModel;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = CategoryModel::all();
        if(!$categories->isEmpty()){
            return response()->json(['success' => true, 'message' => 'Category retrieved successfully', 'data' => $categories], 200);
        }
        return response()->json(['success' => false, 'message' => 'Category not found'], 404);
    }
    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|min:3|max:255',
        ]);
        $category = CategoryModel::create([
            'category_name' => $request->category_name
        ]);
        return response()->json(['success' => true, 'message' => 'Category created successfully', 'data' => $category], 201);
    }
    public function show($category_id)
    {
        $category = CategoryModel::find($category_id);
        if(!$category){
            return response()->json(['success' => false, 'message' => 'Category not found'], 404);
        }
        return response()->json(['success' => true, 'message' => 'Category retrieved successfully', 'data' => $category], 200);
    }
    public function update(Request $request, string $category_id)
    {
        $category = CategoryModel::find($category_id);
        if(!$category){
            return response()->json(['success' => false, 'message' => 'Category not found'], 404);
        }
        $category->update([
            'category_name' => $request->category_name
        ]);
        return response()->json(['success' => true, 'message' => 'Category updated successfully', 'data' => $category], 200);
    }
    public function destroy(string $category_id)
    {
        $category = CategoryModel::find($category_id);
        if(!$category){
            return response()->json(['success' => false, 'message' => 'Category not found'], 404);
        }
        $category->delete();
        return response()->json(['success' => true, 'message' => 'Category deleted successfully'], 200);
    }
}
