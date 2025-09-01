@extends('layout')

@section('content')
    <h2>Edit Book</h2>
    <form action="{{ route('books.update', $book) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" value="{{ $book->title }}" class="form-control" 
            required>
        </div>
        <div class="mb-3">
            <label>Price</label>
            <input type="number" name="price" value="{{ $book->price }}" class="form-control" 
            required>
        </div>
        <button class="btn btn-warning">Update</button>
    </form>
@endsection
