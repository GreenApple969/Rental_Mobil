@extends('Frontend.layout') {{-- Menggunakan layout utama rental kamu --}}

@section('content')
<section class="ftco-section contact-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 mb-5 mt-5">
                <div class="card shadow border-0" style="border-radius: 15px; overflow: hidden;">
                    <div class="card-header bg-primary text-white text-center py-4">
                        <h4 class="mb-0 text-white">Selamat Datang Kembali</h4>
                        <p class="small mb-0">Silakan login untuk mulai menyewa mobil</p>
                    </div>
                    <div class="card-body p-5">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="form-group">
                                <label class="label">Alamat Email</label>
                                <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="form-group">
                                <label class="label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Password Anda" required>
                                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="form-group d-flex justify-content-between">
                                <div class="checkbox-wrap">
                                    <input type="checkbox" name="remember"> Ingat Saya
                                </div>
                                <a href="{{ route('password.request') }}" class="text-primary small">Lupa Password?</a>
                            </div>
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary btn-block py-3">MASUK SEKARANG</button>
                            </div>
                        </form>
                        <p class="text-center mt-4">Belum punya akun? <a href="{{ route('register') }}" class="font-weight-bold">Daftar Sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection