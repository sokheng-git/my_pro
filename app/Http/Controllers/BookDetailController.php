<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BookDetail;

class BookDetailController extends Controller
{
    public function index() { 
    return response()->json(BookDetail::all()); 
}

public function store(Request $request) { 
    $data = BookDetail::create($request->all());
    return response()->json($data, 201); 
}

public function show($id) {
    return response()->json(BookDetail::find($id));
}

public function update(Request $request, $id) {
    $data = BookDetail::find($id);
    $data->update($request->all());
    return response()->json($data);
}

public function destroy($id) {
    BookDetail::destroy($id);
    return response()->json(['message' => 'Deleted']);
}

}
