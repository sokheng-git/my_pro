<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;
class AuthorController extends Controller
{
    public function index() { 
    return response()->json(Author::all()); 
}

public function store(Request $request) { 
    $data = Author::create($request->all());
    return response()->json($data, 201); 
}

public function show($id) {
    return response()->json(Author::find($id));
}

public function update(Request $request, $id) {
    $data = Author::find($id);
    $data->update($request->all());
    return response()->json($data);
}

public function destroy($id) {
    Author::destroy($id);
    return response()->json(['message' => 'Deleted']);
}

}
