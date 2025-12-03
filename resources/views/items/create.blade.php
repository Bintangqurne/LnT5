@extends('layout')

@section('content')
    <h3> Tambah Item </h3>
    <form action="{{ route('items.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for=""> Nama item </label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for=""> Kategori </label>
            <input type="text" name="category" class="form-control">
        </div>

        <div class="mb-3">
            <label for=""> Stock </label>
            <input type="number" name="stock" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for=""> Price </label>
            <input type="number" name="price" class="form-control" required>
        </div>

        <button class="btn btn-success">
            Simpan
        </button>

        <a class="btn btn-secondary" href="{{ route('items.index') }}">
            Kembali
        </a>
    </form>
@endsection