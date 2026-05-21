<?php

namespace App\Http\Controllers\Api;
use App\Models\Book;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Author;
use App\Models\Category;

class BookController extends Controller
{
    
    
    public function index() 
   {
        $books = Book::with(['author', 'category', 'bookDetail'])->get();
    return response()->json($books);
    }

    public function create() 
    {
        $authors = Author::all();
        $categories = Category::all();
        return view('books.create', compact('authors', 'categories'));
    }
    
    
    public function store(Request $request) 
    {
        $request->validate([
            'title' => 'required',
            'price' => 'required|numeric',
            'author_id' => 'required',
            'category_id' => 'required',
    ]);

    Book::create($request->all());
    return redirect()->route('books.index')->with('success', 'សៀវភៅត្រូវបានបញ្ចូលដោយជោគជ័យ');
    }

    public function update(Request $request, $id) 
    {
        $book = Book::findOrFail($id);
        $book->update($request->all());
    return redirect()->route('books.index')->with('success', 'ព័ត៌មានសៀវភៅត្រូវបានកែប្រែ');
    }
    
    public function edit($id) 
    {
        $book = Book::findOrFail($id);
        $authors = Author::all();
        $categories = Category::all();
    return view('books.edit', compact('book', 'authors', 'categories'));
    }
    
    public function show($id) 
    {
      $book = Book::with(['author', 'category', 'bookDetail'])->find($id);
    if (!$book) {
        return response()->json(['message' => 'Not Found'], 404);
    }
    return response()->json($book);
    }

    

    public function destroy($id) 
    {
        $book = Book::findOrFail($id);
        $book->delete();
    return redirect()->route('books.index')->with('success', 'សៀវភៅត្រូវបានលុប');
    }
    
    public function uiIndex()
    {
        $books = Book::with(['author', 'category', 'bookDetail'])->get();
        return view('books.index', compact('books'));
    }
}
