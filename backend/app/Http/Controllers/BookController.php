<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    // List all books
    public function index()
    {
        $books = Book::orderBy('created_at', 'desc')->get();
        return response()->json($books);
    }

    // Create new book
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|max:100|unique:books,isbn',
            'category' => 'nullable|string|max:100',
            'total_copies' => 'required|integer|min:1',
        ]);
        $validated['available_copies'] = $validated['total_copies'];
        $book = Book::create($validated);
        return response()->json($book, 201);
    }

    // Show book
    public function show(Book $book)
    {
        return response()->json($book);
    }

    // Update book
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'author' => 'sometimes|required|string|max:255',
            'isbn' => ['sometimes', 'required', 'string', 'max:100', Rule::unique('books')->ignore($book->id)],
            'category' => 'nullable|string|max:100',
            'total_copies' => 'sometimes|required|integer|min:1',
        ]);
        if (isset($validated['total_copies'])) {
            $diff = $validated['total_copies'] - $book->total_copies;
            $validated['available_copies'] = $book->available_copies + $diff;
            if ($validated['available_copies'] < 0) {
                return response()->json(['error' => 'Cannot reduce total copies below borrowed count'], 400);
            }
        }
        $book->update($validated);
        return response()->json($book);
    }

    // Delete book only if no outstanding borrows
    public function destroy(Book $book)
    {
        if ($book->transactions()->whereNull('return_date')->exists()) {
            return response()->json(['error' => 'Cannot delete a book currently borrowed'], 400);
        }
        $book->delete();
        return response()->json(['message' => 'Book deleted']);
    }
}
