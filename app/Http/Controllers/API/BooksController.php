<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;

class BooksController extends Controller
{
// List all books
public function index()
{

return response()->json(Book::all());
}

// Add a new book
public function store(Request $request)
{
$book = Book::create([
'title' => $request->title,
'author' => $request->author,
'year' => $request->year,
]);

return response()->json([
'message' => 'Book added successfully',
'book' => $book
]);
}



// ========================
    // Get single book
    // ========================
    public function show($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Book not found'
            ], 404);
        }

        return response()->json($book);
    }

    // ========================
    // Update book
    // ========================
    public function update(Request $request, $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Book not found'
            ], 404);
        }

        $book->update([
            'title' => $request->title,
            'author' => $request->author,
            'year' => $request->year,
        ]);

        return response()->json([
            'message' => 'Book updated successfully',
            'book' => $book
        ]);
    }

    // ========================
    // Delete book
    // ========================
    public function destroy($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Book not found'
            ], 404);
        }

        $book->delete();

        return response()->json([
            'message' => 'Book deleted successfully'
        ]);
    }
}