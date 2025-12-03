@extends('layout')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h3>
            Data Inventory
        </h3>
        <a href="{{ route('items.create') }}" class="btn btn-primary">
            + Tambah Item
        </a>
    </div>
    <table class="table table-bordered bg-white">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Stock</th>
                <th>Harga</th>
                <th width="180px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
            <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->category }}</td>
                <td>{{ $item->stock }}</td>
                <td>{{ number_format($item->price) }}</td>
                <td>
                    <a href="{{ route('items.edit', $item->id) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>
                <form action="{{ route('items.destroy', $item->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus item ini?')">
                        Delete
                    </button>
                </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
