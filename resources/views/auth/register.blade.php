@extends('Frontend.layout')

@section('content')
<section class="ftco-section contact-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 mb-5 mt-4">
                <div class="card shadow border-0" style="border-radius: 15px; overflow: hidden;">
                    <div class="card-header bg-dark text-white text-center py-4">
                        <h4 class="mb-0 text-white">Daftar Akun Baru</h4>
                        <p class="small mb-0">Lengkapi data diri untuk kemudahan pemesanan</p>
                    </div>
                    <div class="card-body p-5">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="form-group">
                                <label class="label">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" placeholder="Contoh: Budi Santoso" value="{{ old('name') }}" required>
                                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="form-group">
                                <label class="label">Alamat Email</label>
                                <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required>
                                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="label">Password</label>
                                        <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                                        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="label">Ulangi Password</label>
                                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ketik ulang password" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mt-3">
                                <button type="submit" class="btn btn-primary btn-block py-3 shadow">DAFTAR AKUN</button>
                            </div>
                        </form>
                        <p class="text-center mt-4">Sudah punya akun? <a href="{{ route('login') }}" class="font-weight-bold text-primary">Login Di Sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection