<!--=========================================================
Item Name: Borox - Personal Portfolio HTML Template.
Author: ashishmaraviya
Version: 2
Copyright 2023
============================================================-->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">

    <title>Aditya Brian Salsabil</title>
    <meta name="keywords"
        content="personal portfolio, cv, resume, agency, bootstrap, clean, cv, designer, developer, freelancer, modern, one page portfolio, onepage, personal portfolio, responsive, resume, vcard">
    <meta name="description" content="Best personal portfolio modern html template.">
    <meta name="author" content="ashishmaraviya">

    <!-- site Favicon -->
    <link rel="icon" href="{{ asset('assets/client/portofolio/img/favicon/favicon.png') }}" sizes="32x32">

    <!-- css All Plugins Files -->
    <link rel="stylesheet" href="{{ asset('assets/client/portofolio/css/plugins/animate.css') }}">
    <link rel=" stylesheet" href="{{ asset('assets/client/portofolio/css/plugins/bootstrap.css') }}">
    <link rel=" stylesheet" href="{{ asset('assets/client/portofolio/css/plugins/jquery.fancybox.min.css') }}">
    <link rel=" stylesheet" href="{{ asset('assets/client/portofolio/css/plugins/aos.min.css') }}">
    <link rel=" stylesheet" href="{{ asset('assets/client/portofolio/css/plugins/owl.carousel.min.css') }}">

    <!-- Main Style -->
    <link rel=" stylesheet" id="main_style" href="{{ asset('assets/client/portofolio/css/style.css') }}">
    <link rel=" stylesheet" href="{{ asset('assets/client/portofolio/css/responsive.css') }}">

    <style>
        .bg-ungu {
            color: #7f6ae1;
        }
    </style>
</head>

<body class=" body-bg">

    <!-- Loader -->
    <div hidden id="bx-overlay">
        <span class="loader"> </span>
    </div>

    <!-- Header section -->
    @include('layouts.client.portofolio.inc.navbar-porto')

    <!-- Home section -->
    <section id="home" class="bx-home home-section bx-section padding-tb-80 bg-shape-hero">
        <img id="shape1" class="parallax" src="{{ asset('assets/client/portofolio/img/bg/shape-1.png') }}" alt="shape">
        <img id="shape2" class="parallax top" src="{{ asset('assets/client/portofolio/img/bg/shape-2.png') }}"
            alt="shape">
        <img id="shape3" class="parallax left top" src="{{ asset('assets/client/portofolio/img/bg/shape-3.png') }}"
            alt="shape">
        <img id="shape4" class="parallax left" src="{{ asset('assets/client/portofolio/img/bg/shape-4.png') }}"
            alt="shape">
        <img id="shape5" class="parallax bottom" src="{{ asset('assets/client/portofolio/img/bg/shape-5.png') }}"
            alt="shape">
        <div class="container p-0">
            <div class="row">
                <div class="col-md-6">
                    <div class="basic-details" data-aos="fade-up" data-aos-duration="2000">
                        <div class="info">
                            <span class="primary-color">Halo, Nama Saya</span>
                            <h1>Aditya Brian Salsabil</h1>
                            <h2>Saya Programmer Fullstack Web Developer</h2>
                            <p>Berpengalaman dalam pengembangan web menggunakan berbagai teknologi modern. (Laravel,
                                Codeigniter 3, React.js, Next.js, MySQL, dan PostMan)</p>
                            <div class="buttons">
                                <a class="custom-btn bx-btn" href="javascript:void(0)">Hire Me</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="profile-img">
                        <div class="profile-detail">
                            <img src="{{ asset('assets/client/portofolio/img/bg/girl.png') }}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Home section End -->

    <!-- Service / Skills Section -->
    <section id="service" class="bx-service-section bx-section padding-tb-80 body-bg">
        <div class="container">
            <div class="row">

                <!-- Section Title -->
                <div class="title" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="300">
                    <p class="light-txt">Keahlian</p>
                    <h2>Skills & <span class="primary-clr">Technologies</span></h2>
                </div>

                <!-- Skill 1 -->
                <div class="col-lg-4 col-md-12">
                    <div class="section-card" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="300">
                        <div class="sr-no">
                            <h6>01</h6>
                        </div>
                        <div class="card-description">
                            <img src="{{ asset('assets/client/portofolio/img/service/icon-1.png') }}"
                                alt="Strategy & Planning">
                            <div class="detailed-txt">
                                <h5>System Strategy & Planning</h5>
                                <p>
                                    Merancang struktur sistem seperti ERD, arsitektur kode, serta
                                    menyiapkan proses deployment aplikasi ke server.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Skill 2 -->
                <div class="col-lg-4 col-md-12">
                    <div class="section-card" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="400">
                        <div class="sr-no">
                            <h6>02</h6>
                        </div>
                        <div class="card-description">
                            <img src="{{ asset('assets/client/portofolio/img/service/icon-2.png') }}"
                                alt="Web Development">
                            <div class="detailed-txt">
                                <h5>Web Development</h5>
                                <p>
                                    Mengembangkan aplikasi web dari tahap implementasi hingga pengujian,
                                    termasuk pembuatan website modern (Web 1.0, Web 2.0, <span
                                        class="btn btn-outline-warning btn-sm rounded-pill">Web 3.0⏳</span>) dan REST
                                    API.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Skill 3 -->
                <div class="col-lg-4 col-md-12">
                    <div class="section-card" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="500">
                        <div class="sr-no">
                            <h6>03</h6>
                        </div>
                        <div class="card-description">
                            <img src="{{ asset('assets/client/portofolio/img/service/icon-3.png') }}"
                                alt="SEO Optimization">
                            <div class="detailed-txt">
                                <h5>SEO Optimization</h5>
                                <p>
                                    Mengoptimalkan website agar lebih mudah ditemukan di mesin pencari
                                    melalui penerapan teknik SEO yang tepat.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="border-bottom" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="300"></div>
            </div>
        </div>
    </section>
    <!-- Service section End -->

    <!-- Start About section -->
    <section id="about" class="bx-about-section bx-section padding-b-80">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-12 col-lg-6">
                    <div class="sec-img text-center" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="300">
                        <img src="{{ asset('assets/client/portofolio/img/about/img-1.jpg') }}" alt="" class="img-fluid">
                    </div>
                </div>
                <div class="col-md-12 col-lg-6">
                    <div class="detailed-content" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="300">
                        <div class="title">
                            <p class="light-txt">Tentang Saya</p>
                            <h2>Membangun solusi digital dengan <span class="primary-clr">kreativitas & teknologi</span>
                            </h2>
                            <p>
                                Saya adalah seorang
                                <strong class="bg-ungu">Web Developer</strong>
                                yang berpengalaman dalam membangun
                                <strong class="bg-ungu">sistem web</strong> yang
                                <span class="bg-ungu fw-semibold">scalable</span>,
                                <span class="bg-ungu fw-semibold">aman</span>, dan
                                <span class="bg-ungu fw-semibold">efisien</span>,
                                mulai dari tahap <span class="bg-ungu fw-semibold">perancangan</span> hingga
                                <span class="bg-ungu fw-semibold">pemeliharaan sistem</span>.
                                <br>
                                Saya memiliki pengalaman dalam mengembangkan berbagai jenis aplikasi seperti
                                <strong class="bg-ungu">Sistem Enterprise (ERP)</strong>,
                                <strong class="bg-ungu">Toko Online (E-commerce)</strong>,
                                <span class="bg-ungu fw-semibold">Media Sosial</span>,
                                <span class="bg-ungu fw-semibold">Company Profile</span>,
                                serta layanan berbasis
                                <strong class="bg-ungu">REST API</strong>.
                            </p>
                        </div>
                        <div class="personal-detail">
                            <div class="content">
                                <div class="left">
                                    <div class="name pb">
                                        <span class="info">Nama Lengkap :</span>
                                        <span class="detail">Aditya Brian Salsabil </span>
                                    </div>
                                    <div class="age pb">
                                        <span class="info">Umur :</span>
                                        <span class="detail">25 Tahun</span>
                                    </div>
                                </div>
                                <div class="right">
                                    <div class="ph pb">
                                        <span class="info">Nomor Telepon :</span>
                                        <span class="detail">0822 2615 1419</span>
                                    </div>

                                    <div class="email pb">
                                        <span class="info">Email :</span>
                                        <span class="detail">adityabriansalsabil21@gmail.com</span>
                                    </div>
                                </div>
                            </div>
                            <div class="mail">
                                <div class="mail">
                                    <div class="address">
                                        <span class="info">Alamat Domisili :</span>
                                        <span class="detail">Rawamangun, Jakarta Timur, DKI Jakarta</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End About section -->

    <!-- Start Experience & Education section -->
    <section id="experience" class="bx-experience-section bx-section padding-tb-80">
        <div class="container">
            <div class="shape-1"></div>
            <div class="shape-2"></div>
            <div class="row mb-m-30">
                <div class="title" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="300">
                    <p class="light-txt">Pendidikan dan Pengalaman</p>
                    <h2>My<span class="primary-clr"> achievements</span></h2>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12">
                    <div class="education bx-box" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="400">
                        <h4>Pendidikan</h4>
                        <ul class="timeline">
                            <li class="timeline-item" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="400">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <div class="timeline-info">
                                        <span>2020 - 2024</span>
                                    </div>
                                    <h5 class="timeline-title">Sarjana - Teknik Informatika<span class="sub"></span>
                                    </h5>
                                    <p>
                                        Judul Skripsi : Sistem Pendukung Keputusan Progress Mahasiswa Magang dengan
                                        Metode Simple Additive Weighting (SAW)
                                    </p>
                                </div>
                            </li>
                            <li class="timeline-item" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="600">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <div class="timeline-info">
                                        <span>2016 - 2019</span>
                                    </div>
                                    <h5 class="timeline-title">Siswa - Teknik Bodi Otomotif<span class="sub"></span>
                                    </h5>
                                    <p>Lorem Ipsum Commodo Dolor Sit Amet, Consectetur Adipisicing Elit, Sed Do Eiusmod
                                        Tempor Incididunt Ut Labore Et Dolore Magna Aliqua. Ut Enim Ad Minim Veniam</p>
                                </div>
                            </li>
                            <li hidden class="timeline-item" data-aos="fade-up" data-aos-duration="2000"
                                data-aos-delay="800">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <div class="timeline-info">
                                        <span>June 1, 2009 - 2010</span>
                                    </div>
                                    <h5 class="timeline-title">Higher Secondary<span class="sub">- (A+)</span></h5>
                                    <p>Lorem Ipsum Commodo Dolor Sit Amet, Consectetur Adipisicing Elit, Sed Do Eiusmod
                                        Tempor Incididunt Ut Labore Et Dolore Magna Aliqua. Ut Enim Ad Minim Veniam</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12">
                    <div class="experience bx-box" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="300">
                        <h4>Pengalaman</h4>
                        <ul class="timeline">
                            <li class="timeline-item" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="400">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <div class="timeline-info">
                                        <span class="badge rounded-pill btn btn-outline-success">Januari 2026 -
                                            Sekarang</span>
                                    </div>
                                    <h5 class="timeline-title">Fullstack Web Developer<span class="sub"></span>
                                    </h5>
                                    <p>Pengembangan sistem <span class="text-underline text-success">Enterprise
                                            (ERP)</span>
                                        dengan <span class="bg-ungu">Codeigniter 3 dan
                                            MySQL</span> hingga maintenance system yang berjalan.
                                    </p>
                                </div>
                            </li>
                            <li class="timeline-item" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="800">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <div class="timeline-info">
                                        <span class="badge rounded-pill btn btn-outline-success">Januari 2026 -
                                            Sekarang</span>
                                    </div>
                                    <h5 class="timeline-title">Freelance Web Developer</h5>
                                    <p>
                                        - Membangun website company profile salah satu perusahaan (jakarta) di bidang
                                        jasa konstruksi dan lampu jalan. Website dibangun menggunakan <span
                                            class="bg-ungu">Laravel & MySQL</span>
                                        hingga delpoyment ke server hosting. <br>
                                        - <span class="btn btn-sm rounded-pill  btn-outline-success">⏳Persiapan dan
                                            rancangan sistem untuk ERP NPCI Jateng</span>
                                    </p>
                                </div>
                            </li>
                            <li class="timeline-item" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="600">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <div class="timeline-info">
                                        <span>Januari 2025 - 2026</span>
                                    </div>
                                    <h5 class="timeline-title">Manufacturing Execution System (MES)<span class="sub">-
                                            Staff</span>
                                    </h5>
                                    <p>
                                        - Melakukan Implementasi sistem di lapangan untuk support digitalisasi dalam
                                        proses produksi. <br>
                                        - Maintenance harian dan troubleshooting terhadap device yang ada dilapangan
                                        seperti (Reader RFID, Komputer, dan RFID Tag). <br>
                                        - Monitoring data harian, mengidentifikasi data yang tidak balance secara actual
                                        dengan data yang masuk ke sitem.
                                    </p>
                                </div>
                            </li>
                            <li class="timeline-item" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="800">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <div class="timeline-info">
                                        <span>Oktober 2024</span>
                                    </div>
                                    <h5 class="timeline-title">Panitia Media Pekan Paralimpiade Nasional (PEPARNAS)
                                    </h5>
                                    <p>
                                        Menjadi bagian dari Tim Media NPCI Jawa Tengah sebagai vendor PT Sevenpion pada
                                        Peparnas 2024 di Solo. Bertugas memvalidasi data perolehan medali atlet untuk
                                        memastikan keakuratan dan mencegah manipulasi data, membuat desain konten peraih
                                        medali untuk dipublikasikan di Instagram, serta mengunggah berita harian dari
                                        jurnalis sebagai laporan resmi kegiatan.
                                    </p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Experience & Education Section -->

    <!-- Start Portfolio Section -->
    <section id="portfolio" class="bx-portfolio-section bx-section portfolio padding-tb-80">
        <div class="container">
            <div class="title" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="300">
                <p class="ligh-title">Portfolio</p>
                <h2>My <span class="primary-clr">Portfolio</span></h2>

            </div>
            <div class="row m-b-minus-24px">
                <div class="portfolio-content">
                    <div>
                        <div class="row">
                            <div class="col-sm-12" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="400">
                                <div class="portfolio-tabs">
                                    <ul>
                                        <li class="filter" data-filter="all">ALL</li>
                                        <li class="filter" data-filter=".design">DESIGN</li>
                                        <li class="filter" data-filter=".development">DEVELOPMENT</li>
                                        <li class="filter" data-filter=".graphics">GRAPHICS</li>
                                        <li class="filter" data-filter=".templates">Templates</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12" data-aos="fade-up" data-aos-duration="2000"
                                data-aos-delay="600">
                                <div class="portfolio-content-items">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-6 col-xs-12 mix graphics templates">
                                            <div class="hovereffect">
                                                <div class="portfolio-img">
                                                    <img src="{{ asset('assets/client/portofolio/img/portfolio/img-1.jpg') }}"
                                                        alt="graphics">
                                                    <h3><span>3D Graphics</span><span>Templates</span></h3>
                                                </div>
                                                <div class="overlay">
                                                    <div class="overlay-info">
                                                        <a class="info" href="#">Nitro - Car Service</a>
                                                        <a class="info" data-fancybox="gallery"
                                                            href="{{ asset('assets/client/portofolio/img/portfolio/img-1.jpg') }}"><i
                                                                class="fa-solid fa-arrow-right"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-xs-12 mix design">
                                            <div class="hovereffect">
                                                <div class="portfolio-img">
                                                    <img src="{{ asset('assets/client/portofolio/img/portfolio/img-2.jpg') }}"
                                                        alt="design">
                                                    <h3><span>Web Design</span></h3>
                                                </div>
                                                <div class="overlay">
                                                    <div class="overlay-info">
                                                        <a class="info" href="#">Boros - Artificial Intelligence</a>
                                                        <a class="info" data-fancybox="gallery"
                                                            href="{{ asset('assets/client/portofolio/img/portfolio/img-2.jpg') }}"><i
                                                                class="fa-solid fa-arrow-right"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-xs-12 mix design">
                                            <div class="hovereffect">
                                                <div class="portfolio-img">
                                                    <img src="{{ asset('assets/client/portofolio/img/portfolio/img-3.jpg') }}"
                                                        alt="design">
                                                    <h3><span>Web Design</span></h3>
                                                </div>
                                                <div class="overlay">
                                                    <div class="overlay-info">
                                                        <a class="info" href="#">Mila - Virtual Reality</a>
                                                        <a class="info" data-fancybox="gallery"
                                                            href="{{ asset('assets/client/portofolio/img/portfolio/img-3.jpg') }}"><i
                                                                class="fa-solid fa-arrow-right"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-xs-12 mix development">
                                            <div class="hovereffect">
                                                <div class="portfolio-img">
                                                    <img src="{{ asset('assets/client/portofolio/img/portfolio/img-4.jpg') }}"
                                                        alt="development">
                                                    <h3><span>Development</span></h3>
                                                </div>
                                                <div class="overlay">
                                                    <div class="overlay-info">
                                                        <a class="info" href="#">Sen - Hotel Website</a>
                                                        <a class="info" data-fancybox="gallery"
                                                            href="{{ asset('assets/client/portofolio/img/portfolio/img-4.jpg') }}"><i
                                                                class="fa-solid fa-arrow-right"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-xs-12 mix templates design">
                                            <div class="hovereffect">
                                                <div class="portfolio-img">
                                                    <img src="{{ asset('assets/client/portofolio/img/portfolio/img-1.jpg') }}"
                                                        alt="templates">
                                                    <h3><span>Templates</span><span>Web Design</span></h3>
                                                </div>
                                                <div class="overlay">
                                                    <div class="overlay-info">
                                                        <a class="info" href="#">Ekka - eCommerce template</a>
                                                        <a class="info" data-fancybox="gallery"
                                                            href="{{ asset('assets/client/portofolio/img/portfolio/img-1.jpg') }}"><i
                                                                class="fa-solid fa-arrow-right"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-6 col-xs-12 mix development graphics">
                                            <div class="hovereffect">
                                                <div class="portfolio-img">
                                                    <img src="{{ asset('assets/client/portofolio/img/portfolio/img-2.jpg') }}"
                                                        alt="development">
                                                    <h3><span>Development</span><span>3D Graphics</span></h3>
                                                </div>
                                                <div class="overlay">
                                                    <div class="overlay-info">
                                                        <a class="info" href="#">Bukki - Teck crafts</a>
                                                        <a class="info" data-fancybox="gallery"
                                                            href="{{ asset('assets/client/portofolio/img/portfolio/img-2.jpg') }}"><i
                                                                class="fa-solid fa-arrow-right"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Portfolio Section -->

    <!-- Start News Section -->
    <section id="news" class="bx-news-section bx-section padding-tb-80 bg-shape">
        <div class="container" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="300">
            <div class="shape-1"></div>
            <div class="shape-2"></div>
            <div class="row">
                <div class="title">
                    <p class="light-txt">Butuh Website ?</p>
                    <h2>Daftar<span class="primary-clr"> Harga</span></h2>
                </div>
            </div>
            <div class="bx-news-detail">
                <div class="row">
                    <div class="news-slider">
                        <div class="carousel-wrap">
                            <div class="owl-carousel news-carousel">
                                <div class="item">
                                    <div class="card" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="400">
                                        <img src="{{ asset('assets/client/portofolio/img/news/img-2.jpg') }}" alt="">
                                        <div class="news-card-details">
                                            <p class="primary-clr">By Admin <span class="comments">- 04 Comments</span>
                                            </p>
                                            <h5>Lorem ipsum dolor sit amet.</h5>
                                            <div class="read-more-btn">Read More <a class="info"><i
                                                        class="fa-solid fa-arrow-right"></i></a></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="card" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="400">
                                        <img src="{{ asset('assets/client/portofolio/img/news/img-3.jpg') }}" alt="">
                                        <div class="news-card-details">
                                            <p class="primary-clr">By Admin <span class="comments">- 04 Comments</span>
                                            </p>
                                            <h5>Lorem ipsum dolor sit amet.</h5>
                                            <div class="read-more-btn">Read More <a class="info"><i
                                                        class="fa-solid fa-arrow-right"></i></a></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="item">
                                    <div class="card" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="400">
                                        <img src="{{ asset('assets/client/portofolio/img/news/img-2.jpg') }}" alt="">
                                        <div class="news-card-details">
                                            <p class="primary-clr">By Admin <span class="comments">- 04 Comments</span>
                                            </p>
                                            <h5>Lorem ipsum dolor sit amet.</h5>
                                            <div class="read-more-btn">Read More <a class="info"><i
                                                        class="fa-solid fa-arrow-right"></i></a></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 right-content offset-lg-6">
                        <div class="news-right-img">
                            <img src="{{ asset('assets/client/portofolio/img/news/img-1.jpg') }}" alt="">
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- End News Section -->

    <!-- Start Contact us Section -->
    <section id="contact" class="bx-contact-section bx-section padding-tb-80 body-bg">
        <div class="container">
            <div class="title" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="300">
                <p class="light-txt">form</p>
                <h2>Get In<span class="primary-clr"> Touch</span></h2>
            </div>
            <form>
                <div class="row">

                    <div class="col-md-6" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="300">
                        <div class="border-box">
                            <div class="form-group">
                                <input type="text" class="form-control" id="fname" placeholder="Full Name">
                            </div>
                            <div class="form-group">
                                <input type="email" class="form-control" id="umail" placeholder="Email">
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" id="phone" placeholder="Phone">
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control border-none" id="subject" placeholder="Subject">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="300">
                        <div class="form-group">
                            <textarea class="form-control" id="exampleFormControlTextarea1" rows="7"
                                placeholder="Message"></textarea>
                        </div>
                        <button type="submit" class="custom-btn bx-btn-1">Submit</button>
                    </div>
                </div>

            </form>
        </div>
    </section>
    <!-- End Contact us Section -->

    <!-- Start Footer -->
    @include('layouts.client.portofolio.inc.footer-porto')
    <!-- End Footer -->

    <!-- Page Scroll Top -->
    <div id="scrollup">
        <i class="fa fa-arrow-up" aria-hidden="true"></i>
    </div>

    <!-- Plugins JS -->
    <script src="{{ asset('assets/client/portofolio/js/plugins/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('assets/client/portofolio/js/plugins/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/client/portofolio/js/plugins/jquery.fancybox.min.js') }}"></script>
    <script src="{{ asset('assets/client/portofolio/js/plugins/mixitup.min.js') }}"></script>
    <script src="{{ asset('assets/client/portofolio/js/plugins/fontawesome.js') }}"></script>
    <script src="{{ asset('assets/client/portofolio/js/plugins/aos.min.js') }}"></script>
    <script src="{{ asset('assets/client/portofolio/js/plugins/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/client/portofolio/js/jquery.parallaxmouse.min.js') }}"></script>

    <!-- Main Js -->
    <script src="{{ asset('assets/client/portofolio/js/main.js') }}"></script>

</body>

</html>