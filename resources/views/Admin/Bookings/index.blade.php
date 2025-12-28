@extends('layouts.admin') {{-- Sesuaikan dengan layout admin kamu --}}

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Daftar Semua Pesanan</h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Pelanggan</th>
                        <th>Mobil</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $book)
                    <tr>
                        <td>{{ $book->user->name }}</td>
                        <td>{{ $book->car->title }}</td>
                        <td>Rp {{ number_format($book->total_harga) }}</td>
                        <td>{{ strtoupper($book->status) }}</td>
                        <td>
                            <form action="{{ route('admin.bookings.update', $book->id) }}" method="POST">
                                @csrf @method('PUT')
                                <select name="status" onchange="this.form.submit()" class="form-control form-control-sm">
                                    <option value="pending" {{ $book->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="dibayar" {{ $book->status == 'dibayar' ? 'selected' : '' }}>Dibayar</option>
                                    <option value="selesai" {{ $book->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection