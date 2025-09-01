<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return view('index', compact('books'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'price' => 'required|numeric',
        ]);

        $book = new Book();
        $book->title = $request->title;
        $book->price = $request->price;
        $book->user_id = Auth::id();
        $book->save();

        return redirect()->route('books.index')->with('success', 'Book Added Successfully');
    }

    public function show(Book $book)
    {
        Gate::authorize('view', $book);
        return view('show', compact('book'));
    }

    public function edit(Book $book)
    {
        return view('edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        if($request->user()->cannot('update', $book)){
            abort(403, "you are not authorized");
        }
        // Gate::authorize('update', $book);
        $request->validate([
            'title' => 'required',
            'price' => 'required|numeric',
        ]);

        $book->title = $request->title;
        $book->price = $request->price;
        $book->save();

        return redirect()->route('books.index')->with('success', 'Book Updated Successfully');
    }

    public function destroy(Book $book)
    {
        Gate::authorize('delete', $book);
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book Deleted Successfully');
    }
}
