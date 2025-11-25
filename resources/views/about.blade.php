@extends('layouts.main')

@section('content')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Navbar Start -->
    <div class="container-fluid p-0 nav-bar">
        <nav class="navbar navbar-expand-lg bg-none navbar-dark py-3">
            <a href="index.html" class="navbar-brand px-lg-4 m-0">
                <h1 class="m-0 display-4 text-uppercase text-white">ERTHREE</h1>
            </a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                <div class="navbar-nav ml-auto p-4">
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto py-0 pe-4">
            <a href="{{ route('index') }}"
               class="nav-item nav-link {{ request()->routeIs('index') ? 'active' : '' }}">
               Home
            </a>
            <a href="{{ route('about') }}"
               class="nav-item nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
               About
            </a>
            <a href="{{ route('service') }}"
               class="nav-item nav-link {{ request()->routeIs('service') ? 'active' : '' }}">
               Service
            </a>

            <a href="{{ route('menu') }}"
               class="nav-item nav-link {{ request()->routeIs('menu') ? 'active' : '' }}">
               Menu
            </a>                    
<div class="nav-item dropdown">
    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
    <div class="dropdown-menu m-0">
        <a href="{{ route('reservation') }}"
           class="dropdown-item {{ request()->routeIs('reservation') ? 'active' : '' }}">
           Reservation
        </a>

        <a href="{{ route('testimonial') }}"
           class="dropdown-item {{ request()->routeIs('testimonial') ? 'active' : '' }}">
           Testimonial
        </a>
    </div>
</div>


            <a href="{{ route('contact') }}"
               class="nav-item nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">
               Contact
            </a>
                </div>
            </div>
        </nav>
    </div>
    <!-- Navbar End -->
     
<!-- Page Header Start -->
<div class="container-fluid page-header mb-5 position-relative overlay-bottom">
    <div class="d-flex flex-column align-items-center justify-content-center pt-0 pt-lg-5" style="min-height: 400px">
        <h1 class="display-4 mb-3 mt-0 mt-lg-5 text-white text-uppercase">About Us</h1>
        <div class="d-inline-flex mb-lg-5">
            <p class="m-0 text-white"><a class="text-white" href="/">Home</a></p>
            <p class="m-0 text-white px-2">/</p>
            <p class="m-0 text-white">About Us</p>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- About Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="section-title">
                <h4 class="text-primary text-uppercase" style="letter-spacing: 5px;">About Us</h4>
                <h1 class="display-4">Serving Since 2023</h1>
            </div>
            <div class="row">
                <div class="col-lg-4 py-0 py-lg-5">
                    <h1 class="mb-3">Our Story</h1>
                    <p>Brand ini bermula pada Agustus 2023, dari keinginan sederhana untuk menghadirkan kopi Indonesia dengan kualitas yang bisa dibanggakan. Sejak hari pertama, kami memilih untuk menggunakan biji kopi specialty grade, karena kami percaya bahwa kopi terbaik layak diperkenalkan apa adanya dengan rasa yang jernih, konsisten, dan menggambarkan potensi kopi Indonesia yang sesungguhnya.</p>
                    <p>Kami memilih biru dan putih sebagai warna identitas. Biru memberi kesan tenang dan dapat dipercaya, sementara putih mencerminkan kesederhanaan dan ketulusan. Kedua warna ini menggambarkan apa yang ingin kami hadirkan: pengalaman kopi yang bersih, jujur, dan konsisten.</p>
                    <p>Di setiap langkah, kami berharap dapat memperkenalkan kualitas kopi Indonesia dengan cara yang mudah dinikmati, serta menjadi tempat yang membuat siapa pun merasa ingin kembali.</p>
                </div>
                <div class="col-lg-4 py-5 py-lg-0" style="min-height: 500px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100" src="img/about.png" style="object-fit: cover;">
                    </div>
                </div>
                <div class="col-lg-4 py-0 py-lg-5">
                    <h1 class="mb-3">Our Vision and Mision</h1>
                    <p>Menjadi brand kopi yang dikenal karena kualitas produk, inovasi yang berkelanjutan, dan hospitality yang tulus, serta mampu memperkenalkan potensi terbaik kopi Indonesia kepada lebih banyak orang.</p>
                    <h6 class="mb-3"><i class="fa fa-check text-primary mr-3"></i>Menggunakan biji kopi specialty grade untuk menghadirkan rasa dan pengalaman terbaik dari kopi Indonesia.</h6>
                    <h6 class="mb-3"><i class="fa fa-check text-primary mr-3"></i>Membangun hubungan yang hangat dan berkelanjutan dengan setiap konsumen melalui pelayanan yang ramah dan konsisten.</h6>
                    <h6 class="mb-3"><i class="fa fa-check text-primary mr-3"></i>Mengembangkan produk dan pengalaman kopi secara inovatif, tanpa meninggalkan kualitas dan kesederhanaan yang menjadi dasar brand.</h6>
                    <h6 class="mb-3"><i class="fa fa-check text-primary mr-3"></i>Menciptakan lingkungan yang nyaman dan dapat dipercaya, sejalan dengan identitas warna biru dan putih yang kami gunakan.</h6>
                    <h6 class="mb-3"><i class="fa fa-check text-primary mr-3"></i>Mendukung pertumbuhan komunitas pecinta kopi, dengan memberikan edukasi sederhana dan akses pada kopi berkualitas.</h6>
                </div>
            </div>
        </div>
    </div>
<!-- About End -->

<!-- Team Section Start -->
<div class="container-fluid py-5 bg-light">
    <div class="container">
        <div class="section-title text-center">
            <h4 class="text-primary text-uppercase" style="letter-spacing: 5px;">Our Team</h4>
            <h1 class="display-4">Owner & Staff ERTHREE</h1>
        </div>

        <div class="row g-4 justify-content-center">

            <!-- Card Owner -->
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <img src="img/mas nanda.jpg" class="card-img-top" alt="Owner Photo" style="height: 300px; object-fit: cover;">
                    <div class="card-body text-center">
                        <h5 class="card-title mb-1">Nanda Raihan Pradana</h5>
                        <p class="text-muted">Owner</p>
                    </div>
                </div>
            </div>

            <!-- Staff 1 -->
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <img src="img/nindy.jpg" class="card-img-top" alt="Staff 1" style="height: 300px; object-fit: cover;">
                    <div class="card-body text-center">
                        <h5 class="card-title mb-1">Nindya Pramudita</h5>
                        <p class="text-muted">Barista</p>
                    </div>
                </div>
            </div>

            <!-- Staff 2 -->
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <img src="img/mas syarif.jpg" class="card-img-top" alt="Staff 2" style="height: 300px; object-fit: cover;">
                    <div class="card-body text-center">
                        <h5 class="card-title mb-1">Syarif Rahman</h5>
                        <p class="text-muted">Barista</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Team Section End -->

@endsection