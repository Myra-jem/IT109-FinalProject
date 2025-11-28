<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Book;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // List all transactions with relations
    public function index()
    {
        $transactions = Transaction::with(['member', 'book'])->orderBy('borrow_date', 'desc')->get();
        return response()->json($transactions);
    }

    // Borrow a book
    public function borrow(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|integer|exists:members,id',
            'book_id' => 'required|integer|exists:books,id',
            'due_date' => 'required|date|after:today',
        ]);

        $book = Book::find($validated['book_id']);
        if ($book->available_copies < 1) {
            return response()->json(['error' => 'Book is not available for borrowing'], 400);
        }

        $transaction = Transaction::create([
            'member_id' => $validated['member_id'],
            'book_id' => $validated['book_id'],
            'due_date' => $validated['due_date'],
        ]);

        $book->available_copies -= 1;
        $book->save();

        return response()->json($transaction, 201);
    }

    // Return a book
    public function returnBook($id)
    {
        $transaction = Transaction::find($id);
        if (!$transaction) {
            return response()->json(['error' => 'Transaction not found'], 404);
        }
        if ($transaction->return_date) {
            return response()->json(['error' => 'Book already returned'], 400);
        }

        $transaction->return_date = now();
        $transaction->save();

        $book = Book::find($transaction->book_id);
        $book->available_copies += 1;
        $book->save();

        return response()->json(['message' => 'Book returned successfully']);
    }
}
