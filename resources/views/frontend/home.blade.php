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
    
<div class="hero-wrap ftco-degree-bg" style="background-image: url('frontend/images/bg_1.jpg');" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text justify-content-start align-items-center justify-content-center">
      <div class="col-lg-8 ftco-animate">
        <div class="text w-100 text-center mb-md-5 pb-md-5">
          <h1 class="mb-4">Sewa Mobil Mudah &amp; Cepat di Jakarta</h1>
          <p style="font-size: 18px;">Nikmati perjalanan nyaman dengan pilihan armada terbaik dari Carbook. Proses pemesanan cepat, harga transparan, dan layanan profesional siap mengantar Anda ke mana saja.</p>
          <a href="https://vimeo.com/45830194" class="icon-wrap popup-vimeo d-flex align-items-center mt-4 justify-content-center">
            <div class="icon d-flex align-items-center justify-content-center">
              <span class="ion-ios-play"></span>
            </div>
            <div class="heading-title ml-5">
              <span>Cara mudah sewa mobil di Carbook</span>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>


<section class="ftco-section ftco-no-pt bg-light">
  <div class="container">
    <div class="row no-gutters">
      <div class="col-md-12 featured-top">
        <div class="row no-gutters">
          <div class="col-md-4 d-flex align-items-center">
            <form action="#" class="request-form ftco-animate bg-primary">
              <h2>Atur Perjalanan Anda</h2>
              <div class="form-group">
                <label for="" class="label">Lokasi Penjemputan</label>
                <input type="text" class="form-control" placeholder="Kota, Bandara, Stasiun, dll">
              </div>
              <div class="form-group">
                <label for="" class="label">Lokasi Pengembalian</label>
                <input type="text" class="form-control" placeholder="Kota, Bandara, Stasiun, dll">
              </div>
              <div class="d-flex">
                <div class="form-group mr-2">
                  <label for="" class="label">Tanggal Penjemputan</label>
                  <input type="text" class="form-control" id="book_pick_date" placeholder="Tanggal">
                </div>
                <div class="form-group ml-2">
                  <label for="" class="label">Tanggal Pengembalian</label>
                  <input type="text" class="form-control" id="book_off_date" placeholder="Tanggal">
                </div>
              </div>
              <div class="form-group">
                <label for="" class="label">Waktu Penjemputan</label>
                <input type="text" class="form-control" id="time_pick" placeholder="Jam">
              </div>
              <div class="form-group">
                <input type="submit" value="Sewa Mobil Sekarang" class="btn btn-secondary py-3 px-4">
              </div>
            </form>
          </div>
          <div class="col-md-8 d-flex align-items-center">
            <div class="services-wrap rounded-right w-100">
              <h3 class="heading-section mb-4">Cara Terbaik untuk Menyewa Mobil Impian Anda</h3>
              <div class="row d-flex mb-4">
                <div class="col-md-4 d-flex align-self-stretch ftco-animate">
                  <div class="services w-100 text-center">
                    <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-route"></span></div>
                    <div class="text w-100">
                      <h3 class="heading mb-2">Pilih Lokasi Penjemputan</h3>
                    </div>
                  </div>      
                </div>
                <div class="col-md-4 d-flex align-self-stretch ftco-animate">
                  <div class="services w-100 text-center">
                    <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-handshake"></span></div>
                    <div class="text w-100">
                      <h3 class="heading mb-2">Pilih Penawaran Terbaik</h3>
                    </div>
                  </div>      
                </div>
                <div class="col-md-4 d-flex align-self-stretch ftco-animate">
                  <div class="services w-100 text-center">
                    <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-rent"></span></div>
                    <div class="text w-100">
                      <h3 class="heading mb-2">Reservasi Mobil Anda</h3>
                    </div>
                  </div>      
                </div>
              </div>
              <p><a href="#" class="btn btn-primary py-3 px-4">Reservasi Sekarang</a></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>



<section class="ftco-section ftco-no-pt bg-light">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-12 heading-section text-center ftco-animate mb-5">
        <span class="subheading">Layanan Kami</span>
        <h2 class="mb-2">Mobil Unggulan</h2>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <div class="carousel-car owl-carousel">
          <div class="item">
            <div class="car-wrap rounded ftco-animate">
              <div class="img rounded d-flex align-items-end" style="background-image: url(frontend/images/car-1.jpg);"></div>
              <div class="text">
                <h2 class="mb-0"><a href="#">Mercedes Grand Sedan</a></h2>
                <div class="d-flex mb-3">
                  <span class="cat">Chevrolet</span>
                  <p class="price ml-auto">Rp7.500.000 <span>/hari</span></p>
                </div>
                <p class="d-flex mb-0 d-block"><a href="#" class="btn btn-primary py-2 mr-1">Pesan Sekarang</a> <a href="#" class="btn btn-secondary py-2 ml-1">Lihat Detail</a></p>
              </div>
            </div>
          </div>
          <div class="item">
            <div class="car-wrap rounded ftco-animate">
              <div class="img rounded d-flex align-items-end" style="background-image: url(frontend/images/car-2.jpg);"></div>
              <div class="text">
                <h2 class="mb-0"><a href="#">Mercedes Grand Sedan</a></h2>
                <div class="d-flex mb-3">
                  <span class="cat">Chevrolet</span>
                  <p class="price ml-auto">Rp7.500.000 <span>/hari</span></p>
                </div>
                <p class="d-flex mb-0 d-block"><a href="#" class="btn btn-primary py-2 mr-1">Pesan Sekarang</a> <a href="#" class="btn btn-secondary py-2 ml-1">Lihat Detail</a></p>
              </div>
            </div>
          </div>
          <div class="item">
            <div class="car-wrap rounded ftco-animate">
              <div class="img rounded d-flex align-items-end" style="background-image: url(frontend/images/car-3.jpg);"></div>
              <div class="text">
                <h2 class="mb-0"><a href="#">Mercedes Grand Sedan</a></h2>
                <div class="d-flex mb-3">
                  <span class="cat">Chevrolet</span>
                  <p class="price ml-auto">Rp7.500.000 <span>/hari</span></p>
                </div>
                <p class="d-flex mb-0 d-block"><a href="#" class="btn btn-primary py-2 mr-1">Pesan Sekarang</a> <a href="#" class="btn btn-secondary py-2 ml-1">Lihat Detail</a></p>
              </div>
            </div>
          </div>
          <div class="item">
            <div class="car-wrap rounded ftco-animate">
              <div class="img rounded d-flex align-items-end" style="background-image: url(frontend/images/car-4.jpg);"></div>
              <div class="text">
                <h2 class="mb-0"><a href="#">Mercedes Grand Sedan</a></h2>
                <div class="d-flex mb-3">
                  <span class="cat">Chevrolet</span>
                  <p class="price ml-auto">Rp7.500.000 <span>/hari</span></p>
                </div>
                <p class="d-flex mb-0 d-block"><a href="#" class="btn btn-primary py-2 mr-1">Pesan Sekarang</a> <a href="#" class="btn btn-secondary py-2 ml-1">Lihat Detail</a></p>
              </div>
            </div>
          </div>
        </div>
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

          <p>Carbook adalah solusi terpercaya untuk kebutuhan transportasi Anda. Kami menyediakan layanan sewa mobil dengan armada yang terawat, nyaman, dan siap digunakan kapan saja sesuai kebutuhan Anda.</p>
          <p>Dengan sistem pemesanan yang mudah, harga transparan, dan dukungan pelanggan 24 jam, kami hadir untuk memastikan perjalanan Anda lebih aman, efisien, dan menyenangkan — baik untuk keperluan bisnis, liburan, maupun aktivitas sehari-hari.</p>
          <p><a href="#" class="btn btn-primary py-3 px-4">Cari Kendaraan</a></p>
        </div>
      </div>
    </div>
  </div>
</section>



<section class="ftco-section">
  <div class="container">
    <div class="row justify-content-center mb-5">
      <div class="col-md-7 text-center heading-section ftco-animate">
        <span class="subheading">Layanan Kami</span>
        <h2 class="mb-3">Layanan Terbaru dari Carbook</h2>
      </div>
    </div>
    <div class="row">
      <div class="col-md-3">
        <div class="services services-2 w-100 text-center">
          <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-wedding-car"></span></div>
          <div class="text w-100">
            <h3 class="heading mb-2">Mobil Pernikahan</h3>
            <p>Tampil elegan di hari istimewa Anda dengan layanan mobil pernikahan eksklusif dari kami.</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="services services-2 w-100 text-center">
          <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-transportation"></span></div>
          <div class="text w-100">
            <h3 class="heading mb-2">Transfer Antar Kota</h3>
            <p>Solusi nyaman dan cepat untuk perjalanan antar kota bersama pengemudi profesional kami.</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="services services-2 w-100 text-center">
          <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-car"></span></div>
          <div class="text w-100">
            <h3 class="heading mb-2">Layanan Bandara</h3>
            <p>Jemput atau antar ke bandara tepat waktu tanpa ribet dengan layanan kami yang andal.</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="services services-2 w-100 text-center">
          <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-transportation"></span></div>
          <div class="text w-100">
            <h3 class="heading mb-2">Tur Keliling Kota</h3>
            <p>Jelajahi keindahan kota bersama kami dengan kenyamanan dan fleksibilitas penuh.</p>
          </div>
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
        <h2 class="mb-3">Ingin Menghasilkan Uang Bersama Kami? Jangan Lewatkan Kesempatannya!</h2>
        <a href="#" class="btn btn-primary btn-lg">Daftar Sebagai Pengemudi</a>
      </div>
    </div>
  </div>
</section>



<section class="ftco-section testimony-section bg-light">
  <div class="container">
    <div class="row justify-content-center mb-5">
      <div class="col-md-7 text-center heading-section ftco-animate">
        <span class="subheading">Testimoni</span>
        <h2 class="mb-3">Apa Kata Pelanggan Kami?</h2>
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
                <p class="mb-4">Pelayanan sangat memuaskan! Mobil bersih, nyaman, dan proses penyewaan sangat cepat. Terima kasih Carbook!</p>
                <p class="name">Andi Saputra</p>
                <span class="position">Pebisnis</span>
              </div>
            </div>
          </div>
          <div class="item">
            <div class="testimony-wrap rounded text-center py-4 pb-5">
              <div class="user-img mb-2" style="background-image: url(frontend/images/person_2.jpg)">
              </div>
              <div class="text pt-4">
                <p class="mb-4">Saya suka karena banyak pilihan mobilnya. Proses booking mudah dan harganya terjangkau!</p>
                <p class="name">Lina Marlina</p>
                <span class="position">Desainer Grafis</span>
              </div>
            </div>
          </div>
          <div class="item">
            <div class="testimony-wrap rounded text-center py-4 pb-5">
              <div class="user-img mb-2" style="background-image: url(frontend/images/person_3.jpg)">
              </div>
              <div class="text pt-4">
                <p class="mb-4">Supirnya ramah dan tepat waktu. Mobil dalam kondisi prima, perjalanan jadi makin nyaman!</p>
                <p class="name">Bayu Rahmat</p>
                <span class="position">Karyawan Swasta</span>
              </div>
            </div>
          </div>
          <div class="item">
            <div class="testimony-wrap rounded text-center py-4 pb-5">
              <div class="user-img mb-2" style="background-image: url(frontend/images/person_4.jpg)">
              </div>
              <div class="text pt-4">
                <p class="mb-4">Saya menyewa mobil untuk liburan keluarga. Pelayanan cepat, mobil bersih, dan harga masuk akal!</p>
                <p class="name">Rika Ayu</p>
                <span class="position">Ibu Rumah Tangga</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

>

<section class="ftco-section">
  <div class="container">
    <div class="row justify-content-center mb-5">
      <div class="col-md-7 heading-section text-center ftco-animate">
        <span class="subheading">Blog</span>
        <h2>Artikel Terbaru</h2>
      </div>
    </div>
    <div class="row d-flex">
      <div class="col-md-4 d-flex ftco-animate">
        <div class="blog-entry justify-content-end">
          <a href="blog-single.html" class="block-20" style="background-image: url('frontend/images/image_1.jpg');">
          </a>
          <div class="text pt-4">
            <div class="meta mb-3">
              <div><a href="#">17 Juni 2025</a></div>
              <div><a href="#">Admin</a></div>
              <div><a href="#" class="meta-chat"><span class="icon-chat"></span> 3</a></div>
            </div>
            <h3 class="heading mt-2"><a href="#">Tips Memilih Mobil Sewa yang Tepat untuk Liburan</a></h3>
            <p><a href="#" class="btn btn-primary">Baca selengkapnya</a></p>
          </div>
        </div>
      </div>
      <div class="col-md-4 d-flex ftco-animate">
        <div class="blog-entry justify-content-end">
          <a href="blog-single.html" class="block-20" style="background-image: url('frontend/images/image_2.jpg');">
          </a>
          <div class="text pt-4">
            <div class="meta mb-3">
              <div><a href="#">10 Juni 2025</a></div>
              <div><a href="#">Admin</a></div>
              <div><a href="#" class="meta-chat"><span class="icon-chat"></span> 5</a></div>
            </div>
            <h3 class="heading mt-2"><a href="#">Keuntungan Menggunakan Jasa Rental Mobil Harian</a></h3>
            <p><a href="#" class="btn btn-primary">Baca selengkapnya</a></p>
          </div>
        </div>
      </div>
      <div class="col-md-4 d-flex ftco-animate">
        <div class="blog-entry">
          <a href="blog-single.html" class="block-20" style="background-image: url('frontend/images/image_3.jpg');">
          </a>
          <div class="text pt-4">
            <div class="meta mb-3">
              <div><a href="#">3 Juni 2025</a></div>
              <div><a href="#">Admin</a></div>
              <div><a href="#" class="meta-chat"><span class="icon-chat"></span> 2</a></div>
            </div>
            <h3 class="heading mt-2"><a href="#">Hal yang Perlu Dicek Sebelum Menyewa Mobil</a></h3>
            <p><a href="#" class="btn btn-primary">Baca selengkapnya</a></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
	

<section class="ftco-counter ftco-section img bg-light" id="section-counter">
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
            <span>Total <br>Cabang</span>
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
          <p>Kami berkomitmen memberikan layanan sewa mobil terbaik untuk perjalanan Anda yang aman dan nyaman.</p>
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
            <li><a href="#" class="py-2 d-block">Kebijakan Privasi & Cookie</a></li>
          </ul>
        </div>
      </div>
      <div class="col-md">
        <div class="ftco-footer-widget mb-4">
          <h2 class="ftco-heading-2">Bantuan Pelanggan</h2>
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
              <li><span class="icon icon-map-marker"></span><span class="text">Jl. Contoh No. 203, Jakarta, Indonesia</span></li>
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
          &copy;<script>document.write(new Date().getFullYear());</script> Seluruh hak cipta dilindungi | Template ini dibuat dengan <i class="icon-heart color-danger" aria-hidden="true"></i> oleh <a href="https://colorlib.com" target="_blank">Colorlib</a>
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