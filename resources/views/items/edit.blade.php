@extends('layout')

@section('content')
    <h3> Edit Item </h3>
    <form action="{{ route('items.update', $item->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label for=""> Nama item </label>
            <input type="text" name="name" class="form-control" required value="{{ $item->name }}">
        </div>

        <div class="mb-3">
            <label for=""> Kategori </label>
            <input type="text" name="category" class="form-control" value="{{ $item->category }}">
        </div>

        <div class="mb-3">
            <label for=""> Stock </label>
            <input type="number" name="stock" class="form-control" required value="{{ $item->stock }}">
        </div>

        <div class="mb-3">
            <label for=""> Price </label>
            <input type="number" name="price" class="form-control" required value="{{ $item->price }}">
        </div>

        <button class="btn btn-success">
            Update
        </button>

        <a class="btn btn-secondary" href="{{ route('items.index') }}">
            Kembali
        </a>
    </form>
@endsection
