@extends('layout')

@section('content')
    <h2>Book Details</h2>
    <p><strong>Title:</strong> {{ $book->title }}</p>
    <p><strong>Price:</strong> ${{ $book->price }}</p>
    <a href="{{ route('books.index') }}" class="btn btn-secondary">Back</a>
@endsection
