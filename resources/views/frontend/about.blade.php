<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Carbook</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{asset('frontend/css/open-iconic-bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/animate.css')}}">
    
    <link rel="stylesheet" href="{{asset('frontend/css/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/owl.theme.default.min.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/magnific-popup.css')}}">

    <link rel="stylesheet" href="{{asset('frontend/css/aos.css')}}">

    <link rel="stylesheet" href="{{asset('frontend/css/ionicons.min.css')}}">

    <link rel="stylesheet" href="{{asset('frontend/css/bootstrap-datepicker.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/jquery.timepicker.css')}}">

    
    <link rel="stylesheet" href="{{asset('frontend/css/flaticon.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/icomoon.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/style.css')}}">
  </head>
  <body>
    
	  <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
	    <div class="container">
	      <a class="navbar-brand" href="index.html">Car<span>Book</span></a>
	      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
	        <span class="oi oi-menu"></span> Menu
	      </button>

	      <div class="collapse navbar-collapse" id="ftco-nav">
	        <ul class="navbar-nav ml-auto">
            <li class="nav-item active"><a href="{{route('frontend.home')}}" class="nav-link">Home</a></li>
	          <li class="nav-item"><a href="{{route('frontend.about')}}" class="nav-link">About</a></li>
	          <li class="nav-item"><a href="{{route('frontend.services')}}" class="nav-link">Services</a></li>
	          <li class="nav-item"><a href="{{route('frontend.princing')}}" class="nav-link">Pricing</a></li>
	          <li class="nav-item"><a href="{{route('frontend.cars')}}" class="nav-link">Cars</a></li>
	          <li class="nav-item"><a href="{{route('frontend.blog')}}" class="nav-link">Blog</a></li>
	          <li class="nav-item"><a href="{{route('frontend.contact')}}" class="nav-link">Contact</a></li>
	          <li class="nav-item"><a href="{{route('login')}}" class="nav-link">Login</a></li>
	        </ul>
	      </div>
	    </div>
	  </nav>
    <!-- END nav -->
    
    <section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('frontend/images/bg_3.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start">
          <div class="col-md-9 ftco-animate pb-5">
          	<p class="breadcrumbs"><span class="mr-2"><a href="index.html">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>About us <i class="ion-ios-arrow-forward"></i></span></p>
            <h1 class="mb-3 bread">About Us</h1>
          </div>
        </div>
      </div>
    </section>

<section class="ftco-section ftco-about">
	<div class="container">
		<div class="row no-gutters">
			<div class="col-md-6 p-md-5 img img-2 d-flex justify-content-center align-items-center" style="background-image: url(frontend/images/about.jpg);">
			</div>
			<div class="col-md-6 wrap-about ftco-animate">
				<div class="heading-section heading-section-white pl-md-5">
					<span class="subheading">Tentang Kami</span>
					<h2 class="mb-4">Selamat Datang di Carbook</h2>

					<p>Carbook adalah aplikasi rental mobil terpercaya yang berbasis di Jakarta Selatan. Kami menyediakan berbagai pilihan kendaraan untuk kebutuhan harian maupun perjalanan bisnis Anda.</p>
					<p>Layanan kami mudah diakses, cepat, dan aman. Carbook hadir untuk memberikan kenyamanan dalam setiap perjalanan Anda di wilayah Jabodetabek dan sekitarnya.</p>
					<p><a href="#" class="btn btn-primary py-3 px-4">Cari Kendaraan</a></p>
				</div>
			</div>
		</div>
	</div>
</section>


<section class="ftco-section ftco-intro" style="background-image: url(frontend/images/bg_3.jpg);">
	<div class="overlay"></div>
	<div class="container">
		<div class="row justify-content-end">
			<div class="col-md-6 heading-section heading-section-white ftco-animate">
				<h2 class="mb-3">Ingin Menghasilkan Uang Bersama Kami? Jangan Lewatkan Kesempatannya.</h2>
				<a href="#" class="btn btn-primary btn-lg">Gabung Jadi Pengemudi</a>
			</div>
		</div>
	</div>
</section>



<section class="ftco-section testimony-section bg-light">
  <div class="container">
    <div class="row justify-content-center mb-5">
      <div class="col-md-7 text-center heading-section ftco-animate">
      	<span class="subheading">Testimoni</span>
        <h2 class="mb-3">Klien Kami yang Puas</h2>
      </div>
    </div>
    <div class="row ftco-animate">
      <div class="col-md-12">
        <div class="carousel-testimony owl-carousel ftco-owl">
          <div class="item">
            <div class="testimony-wrap rounded text-center py-4 pb-5">
              <div class="user-img mb-2" style="background-image: url(frontend/images/person_1.jpg)">
              </div>
              <div class="text pt-4">
                <p class="mb-4">Layanan Carbook sangat cepat dan mobilnya dalam kondisi prima. Saya puas dan akan menyewa lagi!</p>
                <p class="name">Roger Scott</p>
                <span class="position">Manajer Pemasaran</span>
              </div>
            </div>
          </div>
          <div class="item">
            <div class="testimony-wrap rounded text-center py-4 pb-5">
              <div class="user-img mb-2" style="background-image: url(frontend/images/person_2.jpg)">
              </div>
              <div class="text pt-4">
                <p class="mb-4">Sangat praktis! Proses pemesanan mobil lewat aplikasi sangat mudah dan cepat.</p>
                <p class="name">Roger Scott</p>
                <span class="position">Desainer Antarmuka</span>
              </div>
            </div>
          </div>
          <div class="item">
            <div class="testimony-wrap rounded text-center py-4 pb-5">
              <div class="user-img mb-2" style="background-image: url(frontend/images/person_3.jpg)">
              </div>
              <div class="text pt-4">
                <p class="mb-4">Pelayanannya ramah dan harga sewanya juga bersaing. Sangat direkomendasikan!</p>
                <p class="name">Roger Scott</p>
                <span class="position">Desainer UI</span>
              </div>
            </div>
          </div>
          <div class="item">
            <div class="testimony-wrap rounded text-center py-4 pb-5">
              <div class="user-img mb-2" style="background-image: url(frontend/images/person_1.jpg)">
              </div>
              <div class="text pt-4">
                <p class="mb-4">Saya sering sewa mobil untuk keperluan kantor, dan Carbook selalu jadi pilihan utama saya.</p>
                <p class="name">Roger Scott</p>
                <span class="position">Pengembang Web</span>
              </div>
            </div>
          </div>
          <div class="item">
            <div class="testimony-wrap rounded text-center py-4 pb-5">
              <div class="user-img mb-2" style="background-image: url(frontend/images/person_1.jpg)">
              </div>
              <div class="text pt-4">
                <p class="mb-4">Mobil bersih dan terawat, sopirnya juga profesional. Terima kasih Carbook!</p>
                <p class="name">Roger Scott</p>
                <span class="position">Analis Sistem</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="ftco-counter ftco-section img" id="section-counter">
	<div class="overlay"></div>
	<div class="container">
		<div class="row">
			<div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
				<div class="block-18">
					<div class="text text-border d-flex align-items-center">
						<strong class="number" data-number="60">0</strong>
						<span>Tahun <br>Pengalaman</span>
					</div>
				</div>
			</div>
			<div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
				<div class="block-18">
					<div class="text text-border d-flex align-items-center">
						<strong class="number" data-number="1090">0</strong>
						<span>Total <br>Mobil</span>
					</div>
				</div>
			</div>
			<div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
				<div class="block-18">
					<div class="text text-border d-flex align-items-center">
						<strong class="number" data-number="2590">0</strong>
						<span>Pelanggan <br>Bahagia</span>
					</div>
				</div>
			</div>
			<div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
				<div class="block-18">
					<div class="text d-flex align-items-center">
						<strong class="number" data-number="67">0</strong>
						<span>Total <br>Kantor Cabang</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>


<footer class="ftco-footer ftco-bg-dark ftco-section">
  <div class="container">
    <div class="row mb-5">
      <div class="col-md">
        <div class="ftco-footer-widget mb-4">
          <h2 class="ftco-heading-2"><a href="#" class="logo">Car<span>book</span></a></h2>
          <p>Carbook adalah layanan rental mobil terpercaya yang berlokasi di Jakarta Selatan. Kami menyediakan berbagai pilihan kendaraan untuk memenuhi kebutuhan perjalanan Anda.</p>
          <ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-5">
            <li class="ftco-animate"><a href="#"><span class="icon-twitter"></span></a></li>
            <li class="ftco-animate"><a href="#"><span class="icon-facebook"></span></a></li>
            <li class="ftco-animate"><a href="#"><span class="icon-instagram"></span></a></li>
          </ul>
        </div>
      </div>
      <div class="col-md">
        <div class="ftco-footer-widget mb-4 ml-md-5">
          <h2 class="ftco-heading-2">Informasi</h2>
          <ul class="list-unstyled">
            <li><a href="#" class="py-2 d-block">Tentang Kami</a></li>
            <li><a href="#" class="py-2 d-block">Layanan</a></li>
            <li><a href="#" class="py-2 d-block">Syarat & Ketentuan</a></li>
            <li><a href="#" class="py-2 d-block">Jaminan Harga Terbaik</a></li>
            <li><a href="#" class="py-2 d-block">Kebijakan Privasi & Cookies</a></li>
          </ul>
        </div>
      </div>
      <div class="col-md">
         <div class="ftco-footer-widget mb-4">
          <h2 class="ftco-heading-2">Dukungan Pelanggan</h2>
          <ul class="list-unstyled">
            <li><a href="#" class="py-2 d-block">FAQ</a></li>
            <li><a href="#" class="py-2 d-block">Metode Pembayaran</a></li>
            <li><a href="#" class="py-2 d-block">Tips Pemesanan</a></li>
            <li><a href="#" class="py-2 d-block">Cara Kerja</a></li>
            <li><a href="#" class="py-2 d-block">Hubungi Kami</a></li>
          </ul>
        </div>
      </div>
      <div class="col-md">
        <div class="ftco-footer-widget mb-4">
          <h2 class="ftco-heading-2">Ada Pertanyaan?</h2>
          <div class="block-23 mb-3">
            <ul>
              <li><span class="icon icon-map-marker"></span><span class="text">Jl. Contoh No. 123, Jakarta Selatan, Indonesia</span></li>
              <li><a href="#"><span class="icon icon-phone"></span><span class="text">+62 812 3456 7890</span></a></li>
              <li><a href="#"><span class="icon icon-envelope"></span><span class="text">info@carbook.co.id</span></a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12 text-center">
        <p>
          &copy;<script>document.write(new Date().getFullYear());</script> Semua Hak Dilindungi | Template ini dibuat dengan <i class="icon-heart color-danger" aria-hidden="true"></i> oleh <a href="https://colorlib.com" target="_blank">Colorlib</a>
        </p>
      </div>
    </div>
  </div>
</footer>

    
  

  <!-- loader -->
  <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>


  <script src="{{asset('frontend/js/jquery.min.js')}}"></script>
  <script src="{{asset('frontend/js/jquery-migrate-3.0.1.min.js')}}"></script>
  <script src="{{asset('frontend/js/popper.min.js')}}"></script>
  <script src="{{asset('frontend/js/bootstrap.min.js')}}"></script>
  <script src="{{asset('frontend/js/jquery.easing.1.3.js')}}"></script>
  <script src="{{asset('frontend/js/jquery.waypoints.min.js')}}"></script>
  <script src="{{asset('frontend/js/jquery.stellar.min.js')}}"></script>
  <script src="{{asset('frontend/js/owl.carousel.min.js')}}"></script>
  <script src="{{asset('frontend/js/jquery.magnific-popup.min.js')}}"></script>
  <script src="{{asset('frontend/js/aos.js')}}"></script>
  <script src="{{asset('frontend/js/jquery.animateNumber.min.js')}}"></script>
  <script src="{{asset('frontend/js/bootstrap-datepicker.js')}}"></script>
  <script src="{{asset('frontend/js/jquery.timepicker.min.js')}}"></script>
  <script src="{{asset('frontend/js/scrollax.min.js')}}"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
  <script src="{{asset('frontend/js/google-map.js')}}"></script>
  <script src="{{asset('frontend/js/main.js')}}"></script>
    
  </body>
</html>