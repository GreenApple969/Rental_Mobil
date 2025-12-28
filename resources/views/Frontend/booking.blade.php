@extends('Frontend.layout')

@section('content')
<section class="ftco-section ftco-no-pt bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 mt-5">
                <div class="card shadow border-0" style="border-radius: 15px; overflow: hidden;">
                    <div class="card-body p-0">
                        <div class="row no-gutters">
                            <div class="col-md-5 bg-dark p-5 text-white">
                                <h3 class="text-white mb-4">Detail Mobil</h3>
                                <img src="{{ asset($car->thumbnail) }}" class="img-fluid rounded mb-4" alt="{{ $car->title }}">
                                <h4>{{ $car->title }}</h4>
                                <ul class="list-unstyled mt-4">
                                    <li class="mb-2"><span class="icon-dashboard mr-2"></span> {{ $car->transmission }}</li>
                                    <li class="mb-2"><span class="icon-person mr-2"></span> {{ $car->seat }} Kursi</li>
                                    <li class="mb-2"><span class="icon-local_gas_station mr-2"></span> {{ $car->fuel }}</li>
                                </ul>
                                <hr style="border-color: rgba(255,255,255,0.1);">
                                <p class="h5">Harga: <span class="text-primary">Rp {{ number_format($car->price) }}</span> / hari</p>
                            </div>

                            <div class="col-md-7 p-5 bg-white">
                                <h3 class="mb-4">Form Penyewaan</h3>
                                <form action="{{ route('booking.store', $car->id) }}" method="POST">
                                    @csrf
                                    <div class="form-group">
                                        <label class="font-weight-bold">Tanggal Mulai</label>
                                        <input type="date" name="tgl_mulai" id="tgl_mulai" class="form-control" min="{{ date('Y-m-d') }}" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="font-weight-bold">Tanggal Selesai</label>
                                        <input type="date" name="tgl_selesai" id="tgl_selesai" class="form-control" min="{{ date('Y-m-d') }}" required>
                                    </div>

                                    <div class="p-3 mb-4 mt-4" style="background: #f8f9fa; border-left: 5px solid #f96d00;">
                                        <p class="mb-1 text-muted">Estimasi Biaya ( <span id="durasi_hari">0</span> Hari )</p>
                                        <h2 class="font-weight-bold text-dark" id="display_total">Rp 0</h2>
                                    </div>

                                    <button type="submit" class="btn btn-primary py-3 px-5 btn-block font-weight-bold">
                                        Konfirmasi Sewa Sekarang
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    const hargaPerHari = {{ $car->price }};
    const inputMulai = document.getElementById('tgl_mulai');
    const inputSelesai = document.getElementById('tgl_selesai');
    const displayTotal = document.getElementById('display_total');
    const displayHari = document.getElementById('durasi_hari');

    function hitungTotal() {
        if (inputMulai.value && inputSelesai.value) {
            const start = new Date(inputMulai.value);
            const end = new Date(inputSelesai.value);
            
            // Hitung selisih milidetik dan ubah ke hari
            const diffTime = end - start;
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            
            if (diffDays > 0) {
                const total = diffDays * hargaPerHari;
                displayHari.innerText = diffDays;
                displayTotal.innerText = 'Rp ' + total.toLocaleString('id-ID');
            } else if (diffDays === 0) {
                displayHari.innerText = 1;
                displayTotal.innerText = 'Rp ' + hargaPerHari.toLocaleString('id-ID');
            } else {
                displayHari.innerText = 0;
                displayTotal.innerText = 'Rp 0';
            }
        }
    }

    inputMulai.addEventListener('change', hitungTotal);
    inputSelesai.addEventListener('change', hitungTotal);
</script>
@endsection