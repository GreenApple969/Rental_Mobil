@extends('Frontend.layout')

@section('content')
<section class="ftco-section bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <h2 class="mb-4">Riwayat Sewa Saya</h2>
                <div class="table-responsive">
                    <table class="table table-white shadow-sm" style="background: #fff; border-radius: 10px;">
                        <thead class="thead-primary">
                            <tr>
                                <th>Mobil</th>
                                <th>Tgl Mulai</th>
                                <th>Tgl Selesai</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $book)
                            <tr>
                                <td>{{ $book->car->title }}</td>
                                <td>{{ $book->tgl_mulai }}</td>
                                <td>{{ $book->tgl_selesai }}</td>
                                <td>Rp {{ number_format($book->total_harga) }}</td>
                                <td>
                                    @if($book->status == 'pending')
                                        <span class="badge badge-warning">Menunggu Konfirmasi</span>
                                    @elseif($book->status == 'dibayar')
                                        <span class="badge badge-success">Sudah Dibayar</span>
                                    @else
                                        <span class="badge badge-secondary">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection