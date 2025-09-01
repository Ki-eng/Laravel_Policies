@extends('layout')

@section('content')
    <h2>All Books</h2>
    <a href="{{ route('books.create') }}" class="btn btn-success mb-3">Add Book</a>
    
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <tr>
            <th>Id</th>
            <th>TITLE</th>
            <th>PRICE</th>
            <th>VIEW</th>
            <th>UPDATE</th>
            <th>DELETE</th>
        </tr>
        @foreach ($books as $book)
        <tr>
            <td> {{ $book->id }} </td>
            <td> {{ $book->title }} </td>
            <td> {{ $book->price }} </td>

            <td> <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-primary">View</a> </td>
            <td><a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">Update</a></td>
            <td> <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger">Delete</button>
            </form> </td>

            {{-- **** --}}

            {{-- @unless (Auth::user()->can('update', $book))
            <td> <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-primary">View</a> </td>
            <td><a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">Update</a></td>
            <td> <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger">Delete</button>
            </form> </td>
            @endunless --}}

            {{-- **** --}}

            {{-- @if (Auth::user()->can('update', $book))
            <td> <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-primary">View</a> </td>
            <td><a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">Update</a></td>
            <td> <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger">Delete</button>
            </form> </td> 
            @endif --}}

            {{-- **** --}}

            {{-- @canany(['update', 'view', 'delete'], $book)
            <td> <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-primary">View</a> </td>
            <td><a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">Update</a></td>
            <td> <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger">Delete</button>
            </form> </td> 
            @else
            <td><h6>Not Authorized.</h6></td> 
            @endcanany --}}

        

            {{-- **** --}}
            {{-- @can('update', $book)
            <td> <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-primary">View</a> </td>
            <td><a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">Update</a></td>
            <td> <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger">Delete</button>
            </form> </td> 
            @else
            <td><h6>Not Authorized.</h6></td> 
            @endcan --}}

            {{-- **** --}}

            {{-- @can('update', $book)
            <td> <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-primary">View</a> </td>
            <td><a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">Update</a></td>
            @endcan 
             @can('delete', $book)
            <td> <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger">Delete</button>
            </form> </td> 
            @endcan --}}
            
        </tr>
        @endforeach                                
    </table>
@endsection
