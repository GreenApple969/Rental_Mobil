<!DOCTYPE html>
<html lang="en">

<head>
  <title>Rental Mobil</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('frontend/css/open-iconic-bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('frontend/css/animate.css') }}">
  <link rel="stylesheet" href="{{ asset('frontend/css/owl.carousel.min.css') }}">
  <link rel="stylesheet" href="{{ asset('frontend/css/owl.theme.default.min.css') }}">
  <link rel="stylesheet" href="{{ asset('frontend/css/magnific-popup.css') }}">
  <link rel="stylesheet" href="{{ asset('frontend/css/aos.css') }}">
  <link rel="stylesheet" href="{{ asset('frontend/css/ionicons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap-datepicker.css') }}">
  <link rel="stylesheet" href="{{ asset('frontend/css/jquery.timepicker.css') }}">
  <link rel="stylesheet" href="{{ asset('frontend/css/flaticon.css') }}">
  <link rel="stylesheet" href="{{ asset('frontend/css/icomoon.css') }}">
  <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">

  
</head>

<body>

  <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
    <div class="container">
      <a class="navbar-brand" href="{{ route('homepage') }}">Rental<span>Mobil</span></a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav"
        aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="oi oi-menu"></span> Menu
      </button>

      <div class="collapse navbar-collapse" id="ftco-nav">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item {{ request()->is('/') ? 'active' : '' }}"><a href="{{route('homepage')}}" class="nav-link">Beranda</a></li>
          <li class="nav-item {{ request()->is('car') ? 'active' : '' }}"><a href="{{route('car')}}" class="nav-link">Mobil</a></li>
          <li class="nav-item {{ request()->is('contact') ? 'active' : '' }}"><a href="{{route('contact')}}" class="nav-link">Kontak</a></li>
          <li class="nav-item"><a href="{{ route('my_booking') }}" class="nav-link">Riwayat Sewa</a></li>
          
          <li class="nav-item ml-lg-2"></li> {{-- FITUR LOGIN/LOGOUT --}}
          @auth
            {{-- Muncul jika sudah login --}}
            @if(Auth::user()->role === 'admin')
              <li class="nav-item"><a href="/admin" class="nav-link" style="color: #f96d00;">Panel Admin</a></li>
            @endif
            
            <li class="nav-item">
              <form method="POST" action="{{ route('logout') }}" id="logout-form" style="display: none;">
                @csrf
              </form>
              <a href="{{ route('logout') }}" class="nav-link" 
                 onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Logout ({{ Auth::user()->name }})
              </a>
            </li>
          @else
            {{-- Muncul jika belum login --}}
            <li class="nav-item"><a href="{{ route('login') }}" class="nav-link">Login</a></li>
            <li class="nav-item"><a href="{{ route('register') }}" class="nav-link">Daftar</a></li>
          @endauth
        </ul>
      </div>
    </div>
  </nav>

  @yield('content')

  {{-- FOOTER TETAP SAMA SEPERTI SEBELUMNYA --}}
  <footer class="ftco-footer ftco-bg-dark ftco-section">
    {{-- ... (Isi footer kamu) ... --}}
    <div class="container">
        <div class="row mb-5">
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2"><a href="#" class="logo">Rental<span>Mobil</span></a></h2>
              <p>Butuh mobil? Rental Mobil menyediakan beragam pilihan kendaraan yang siap mengantar Anda ke mana saja, kapan saja.</p>
            </div>
          </div>
          <div class="col-md">
            <div class="ftco-footer-widget mb-4 ml-md-5">
              <h2 class="ftco-heading-2">Informasi</h2>
              <ul class="list-unstyled">
                <li><a href="#" class="py-2 d-block">Tentang Kami</a></li>
                <li><a href="#" class="py-2 d-block">Syarat dan Ketentuan</a></li>
              </ul>
            </div>
          </div>
          <div class="col-md">
             <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">Hubungi Kami</h2>
              <div class="block-23 mb-3">
                <ul>
                  <li><span class="icon icon-map-marker"></span><span class="text">Jakarta, Indonesia</span></li>
                  <li><a href="#"><span class="icon icon-phone"></span><span class="text">+62 812 3456 789</span></a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
  </footer>

  {{-- LOADER & SCRIPTS TETAP SAMA --}}
  <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px">
      <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee" />
      <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10"
        stroke="#F96D00" />
    </svg></div>

  <script src="{{ asset('frontend/js/jquery.min.js') }}"></script>
  <script src="{{ asset('frontend/js/jquery-migrate-3.0.1.min.js') }}"></script>
  <script src="{{ asset('frontend/js/popper.min.js') }}"></script>
  <script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('frontend/js/jquery.easing.1.3.js') }}"></script>
  <script src="{{ asset('frontend/js/jquery.waypoints.min.js') }}"></script>
  <script src="{{ asset('frontend/js/jquery.stellar.min.js') }}"></script>
  <script src="{{ asset('frontend/js/owl.carousel.min.js') }}"></script>
  <script src="{{ asset('frontend/js/jquery.magnific-popup.min.js') }}"></script>
  <script src="{{ asset('frontend/js/aos.js') }}"></script>
  <script src="{{ asset('frontend/js/jquery.animateNumber.min.js') }}"></script>
  <script src="{{ asset('frontend/js/bootstrap-datepicker.js') }}"></script>
  <script src="{{ asset('frontend/js/jquery.timepicker.min.js') }}"></script>
  <script src="{{ asset('frontend/js/scrollax.min.js') }}"></script>
  <script src="{{ asset('frontend/js/main.js') }}"></script>

</body>
</html>