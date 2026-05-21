<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
   public function index() { 
    return response()->json(Category::all()); 
}

public function store(Request $request) { 
    $data = Category::create($request->all());
    return response()->json($data, 201); 
}

public function show($id) {
    return response()->json(Category::find($id));
}

public function update(Request $request, $id) {
    $data = Category::find($id);
    $data->update($request->all());
    return response()->json($data);
}

public function destroy($id) {
    Category::destroy($id);
    return response()->json(['message' => 'Deleted']);
}

}
