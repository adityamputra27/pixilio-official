@extends('partials.header')
@section('content')
<section class="hero-section py-5" id="home">
    <div class="hero-content position-relative overflow-hidden">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-10">
                    <div class="wow fadeInUp" data-wow-duration="1s" data-wow-delay=".25s">
                        <div class="text-center">
                            <div class="d-flex justify-content-center align-items-center gap-2">
                                <img src="assets/img/logo-primary-icon.png" width="20" alt="" />
                                <h3 class="fw-medium">Pixilio Digital ID</h3>
                            </div>
                            <h1 class="my-3">
                                <span class="typed" data-type-text="Carpenters"></span>
                            </h1>
                            {{-- <p class="mb-3">
                                Kamu bisa cari semua produk digital disini, template presentasi, buku edukatif, CV, animasi video,
                                dan tools Excel <b>siap pakai</b> tanpa ribet! 🎉
                            </p> --}}
                            <p class="mb-3 fs-4 text-dark">
                                Cari <strong>template presentasi, buku edukatif, CV, animasi video</strong>, dan tools Excel terbaik yang langsung bisa kamu download tanpa ribet 🎉
                            </p>
                            {{-- <p class="mb-4 text-linear-primary fw-semibold">
                                Semua konten sudah dikurasi secara profesional dan siap digunakan untuk kebutuhan kuliah, kerja, maupun proyek pribadi kamu.
                            </p> --}}

                            <small class="mb-3 d-block"
                                >Powered by
                                <a href="https://dittmptrr27.com" target="_blank">dittmptrr27.com</a>
                            </small>
                            <div class="banner-form bg-white border mb-3">
                                <form action="#">
                                    <div class="d-md-flex align-items-center">
                                        <div class="input-group mb-2">
                                            <span class="input-group-text px-1"><i class="ti ti-search"></i></span>
                                            <input
                                                type="text"
                                                class="form-control"
                                                placeholder="Kamu butuh apa? Cari disini yuk!"
                                            />
                                        </div>
                                        <div class="mb-2">
                                            <a
                                                href="/products"
                                                class="btn btn-linear-primary d-inline-flex align-items-center w-100"
                                            >
                                                <i class="feather-search me-2"></i>
                                                Cari Sekarang
                                            </a>
                                        </div>
                                    </div>
                                </form>
                                <img src="assets/img/bg/bg-06.svg" alt="img" class="shape-06 round-animate" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- /Hero Section -->

<!-- Section 1 Juta Produk Digital -->
<section class="section highlight-million py-5 my-5">
    <div class="container">
        <div class="row align-items-center">
            <!-- Text Side -->
            <div class="col-lg-5 wow fadeInLeft" data-wow-delay="0.5s">
                <h1 class="fw-bold mb-3">
                    Lebih dari <span class="text-linear-primary">1.000.000+</span><br />
                    Produk Digital Siap Pakai & Download!
                </h1>
                <p class="text-dark mt-4 mb-5">
                    Semua yang kamu butuhkan mulai dari template presentasi, buku edukatif, hingga tools desain semuanya bisa kamu unduh <b>instan</b>, <b>tanpa langganan</b>.
                </p>
                <a href="/products" class="btn btn-linear-primary btn-lg">
                    Lihat Produk Sekarang <i class="ti ti-arrow-right ms-2"></i>
                </a>
            </div>

            <!-- Illustration Side -->
            <div class="col-lg-7 text-center wow fadeInRight" data-wow-delay="1s">
                <dotlottie-wc src="https://lottie.host/2989cd93-396d-4b6d-81de-5f7ef20e7422/jGsoP8xxGP.lottie" style="width: 900px;" speed="1" autoplay loop></dotlottie-wc>
            </div>
        </div>
    </div>
</section>

<!-- Category Section -->
<section class="section category-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center wow fadeInUp" data-wow-delay="0.2s">
                <div class="section-header text-center mb-4">
                    <h2 class="mb-1 fw-bold">
                        Temukan <span class="text-linear-primary">Kategori Produk Digital</span> Sesuai Kebutuhanmu
                    </h2>
                    <p class="sub-title text-muted">
                        Dari template skripsi, desain CV, tools Excel, hingga buku edukatif — kami sediakan berbagai kategori agar kamu mudah menemukan yang kamu cari 🎯
                    </p>
                </div>

            </div>
        </div>
        <div class="row g-4 row-cols-xxl-6 row-cols-xl-6 row-cols-md-4 row-cols-sm-2 row-cols-1 justify-content-center">
            <!-- Kategori 1: PPT Skripsi -->
            <div class="col d-flex">
                <div class="category-item text-center flex-fill wow fadeInUp" data-wow-delay="0.1s">
                    <h6 class="fs-18 mb-1">📄 PPT Skripsi</h6>
                    <p class="fs-14 mb-0">56 Produk</p>
                </div>
            </div>

            <!-- Kategori 2: PPT Sempro -->
            <div class="col d-flex">
                <div class="category-item text-center flex-fill wow fadeInUp" data-wow-delay="0.15s">
                    <h6 class="fs-18 mb-1">🧑‍🏫 PPT Sempro</h6>
                    <p class="fs-14 mb-0">22 Produk</p>
                </div>
            </div>

            <!-- Kategori 3: PPT Proposal -->
            <div class="col d-flex">
                <div class="category-item text-center flex-fill wow fadeInUp" data-wow-delay="0.2s">
                    <h6 class="fs-18 mb-1">📝 PPT Proposal</h6>
                    <p class="fs-14 mb-0">17 Produk</p>
                </div>
            </div>

            <!-- Kategori 4: Template Resume -->
            <div class="col d-flex">
                <div class="category-item text-center flex-fill wow fadeInUp" data-wow-delay="0.25s">
                    <h6 class="fs-18 mb-1">📃 Template Resume</h6>
                    <p class="fs-14 mb-0">24 Produk</p>
                </div>
            </div>

            <!-- Kategori 5: Template CV -->
            <div class="col d-flex">
                <div class="category-item text-center flex-fill wow fadeInUp" data-wow-delay="0.3s">
                    <h6 class="fs-18 mb-1">👤 Template CV</h6>
                    <p class="fs-14 mb-0">20 Produk</p>
                </div>
            </div>

            <!-- Kategori 6: Template Finance Excel -->
            <div class="col d-flex">
                <div class="category-item text-center flex-fill wow fadeInUp" data-wow-delay="0.35s">
                    <h6 class="fs-18 mb-1">💰 Finance Excel</h6>
                    <p class="fs-14 mb-0">12 Produk</p>
                </div>
            </div>

            <!-- Kategori 7: Template Jadwal Excel -->
            <div class="col d-flex">
                <div class="category-item text-center flex-fill wow fadeInUp" data-wow-delay="0.4s">
                    <h6 class="fs-18 mb-1">🗓️ Jadwal Excel</h6>
                    <p class="fs-14 mb-0">10 Produk</p>
                </div>
            </div>

            <!-- Kategori 8: Buku Cerita Anak -->
            <div class="col d-flex">
                <div class="category-item text-center flex-fill wow fadeInUp" data-wow-delay="0.45s">
                    <h6 class="fs-18 mb-1">📚 Buku Anak</h6>
                    <p class="fs-14 mb-0">15 Produk</p>
                </div>
            </div>

            <!-- Kategori 9: Buku Agama -->
            <div class="col d-flex">
                <div class="category-item text-center flex-fill wow fadeInUp" data-wow-delay="0.5s">
                    <h6 class="fs-18 mb-1">🕌 Buku Agama</h6>
                    <p class="fs-14 mb-0">10 Produk</p>
                </div>
            </div>

            <!-- Kategori 10: Buku Pelajaran -->
            <div class="col d-flex">
                <div class="category-item text-center flex-fill wow fadeInUp" data-wow-delay="0.55s">
                    <h6 class="fs-18 mb-1">📖 Buku Pelajaran</h6>
                    <p class="fs-14 mb-0">8 Produk</p>
                </div>
            </div>

            <!-- Kategori 11: Mockup Desain -->
            <div class="col d-flex">
                <div class="category-item text-center flex-fill wow fadeInUp" data-wow-delay="0.6s">
                    <h6 class="fs-18 mb-1">🎨 Mockup Desain</h6>
                    <p class="fs-14 mb-0">14 Produk</p>
                </div>
            </div>

            <!-- Kategori 12: Animasi Video -->
            <div class="col d-flex">
                <div class="category-item text-center flex-fill wow fadeInUp" data-wow-delay="0.65s">
                    <h6 class="fs-18 mb-1">🎬 Animasi Video</h6>
                    <p class="fs-14 mb-0">9 Produk</p>
                </div>
            </div>
            <!-- Kategori: Icon Pack -->
            <div class="col d-flex">
                <div class="category-item text-center flex-fill wow fadeInUp" data-wow-delay="0.7s">
                    <h6 class="fs-18 mb-1">🧩 Icon Pack</h6>
                    <p class="fs-14 mb-0">32 Produk</p>
                </div>
            </div>

            <!-- Kategori: UI Kit -->
            <div class="col d-flex">
                <div class="category-item text-center flex-fill wow fadeInUp" data-wow-delay="0.75s">
                    <h6 class="fs-18 mb-1">💡 UI Kit</h6>
                    <p class="fs-14 mb-0">18 Produk</p>
                </div>
            </div>

            <!-- Kategori: Infografik -->
            <div class="col d-flex">
                <div class="category-item text-center flex-fill wow fadeInUp" data-wow-delay="0.8s">
                    <h6 class="fs-18 mb-1">📊 Infografik</h6>
                    <p class="fs-14 mb-0">14 Produk</p>
                </div>
            </div>

            <!-- Kategori: Sound FX -->
            <div class="col d-flex">
                <div class="category-item text-center flex-fill wow fadeInUp" data-wow-delay="0.85s">
                    <h6 class="fs-18 mb-1">🎵 Sound FX</h6>
                    <p class="fs-14 mb-0">11 Produk</p>
                </div>
            </div>

            <!-- Kategori: Thumbnail YouTube -->
            <div class="col d-flex">
                <div class="category-item text-center flex-fill wow fadeInUp" data-wow-delay="0.9s">
                    <h6 class="fs-18 mb-1">📺 Thumbnail YouTube</h6>
                    <p class="fs-14 mb-0">7 Produk</p>
                </div>
            </div>

            <!-- Kategori: Social Media Template -->
            <div class="col d-flex">
                <div class="category-item text-center flex-fill wow fadeInUp" data-wow-delay="0.95s">
                    <h6 class="fs-18 mb-1">📱 Template Sosial Media</h6>
                    <p class="fs-14 mb-0">19 Produk</p>
                </div>
            </div>

        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="text-center view-all wow fadeInUp" data-wow-delay="0.2s">
                    <a href="categories.html" class="btn btn-linear-primary">Lihat Semua<i class="ti ti-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- /Category Section -->

<!-- Popular Section -->
<section class="section popular-section py-5 my-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center wow fadeInUp" data-wow-delay="0.2s">
                <div class="section-header text-center mb-4">
                    <h2 class="mb-1 fw-bold">
                        Semua Kebutuhan Digital Kamu, Ada di <span class="text-linear-primary">Pixilio</span>!
                    </h2>
                    <p class="sub-title text-muted">
                        Dengan lebih dari <strong>1 juta produk digital</strong> siap pakai, kamu bisa temukan apa pun yang kamu butuhkan untuk kuliah, kerja, atau bisnis.
                    </p>
                </div>
            </div>
        </div>
        <ul class="nav nav-tabs nav-tabs-solid justify-content-center mb-4">
            <li class="nav-item mb-3">
                <a class="nav-link active" href="#ppt-skripsi" data-bs-toggle="tab">📄 PPT Skripsi</a>
            </li>
            <li class="nav-item mb-3">
                <a class="nav-link" href="#ppt-sempro" data-bs-toggle="tab">🧑‍🏫 PPT Sempro</a>
            </li>
            <li class="nav-item mb-3">
                <a class="nav-link" href="#ppt-proposal" data-bs-toggle="tab">📝 PPT Proposal</a>
            </li>
            <li class="nav-item mb-3">
                <a class="nav-link" href="#template-resume" data-bs-toggle="tab">📃 Resume</a>
            </li>
            <li class="nav-item mb-3">
                <a class="nav-link" href="#template-cv" data-bs-toggle="tab">👤 CV</a>
            </li>
            <li class="nav-item mb-3">
                <a class="nav-link" href="#excel-tools" data-bs-toggle="tab">📊 Excel Tools</a>
            </li>
            <li class="nav-item mb-3">
                <a class="nav-link" href="#buku" data-bs-toggle="tab">📚 Buku Digital</a>
            </li>
            <li class="nav-item mb-3">
                <a class="nav-link" href="#animasi-video" data-bs-toggle="tab">🎬 Animasi</a>
            </li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane fade active show" id="computer-service">
                <div class="feature-slider owl-carousel nav-center">
                    <div class="service-item wow fadeInUp border shadow-sm" data-wow-delay="0.2s">
                        <div class="service-img overflow-hidden border-bottom">
                            <a href="https://lynk.id/produk-ppt-skripsi">
                                <img
                                    src="/assets/cover-example.png"
                                    class="img-fluid"
                                    alt="PPT Skripsi Elegan"
                                />
                            </a>
                            <div class="fav-item d-flex align-items-center justify-content-between w-100">
                                <span class="badge bg-primary">PPT Skripsi</span>
                                <a href="javascript:void(0);" class="fav-icon border">
                                    <i class="fa fa-shopping-cart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="service-content border-0">
                            <h6 class="mb-1 text-truncate">
                                <a href="https://lynk.id/produk-ppt-skripsi" target="_blank">PPT Skripsi Elegan Pack</a>
                            </h6>
                            <p class="fs-14 mb-0 text-truncate">Paket template siap edit, profesional</p>
                            <p>Rp 35.000</p>
                        </div>
                    </div>
                    <div class="service-item wow fadeInUp border shadow-sm" data-wow-delay="0.2s">
                        <div class="service-img overflow-hidden border-bottom">
                            <a href="https://lynk.id/produk-ppt-skripsi">
                                <img
                                    src="/assets/cover-example.png"
                                    class="img-fluid"
                                    alt="PPT Skripsi Elegan"
                                />
                            </a>
                            <div class="fav-item d-flex align-items-center justify-content-between w-100">
                                <span class="badge bg-primary">PPT Skripsi</span>
                                <a href="javascript:void(0);" class="fav-icon border">
                                    <i class="ti ti-heart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="service-content border-0">
                            <h6 class="mb-1 text-truncate">
                                <a href="https://lynk.id/produk-ppt-skripsi" target="_blank">PPT Skripsi Elegan Pack</a>
                            </h6>
                            <p class="fs-14 mb-0 text-truncate">Paket template siap edit, profesional</p>
                            <p>Rp 35.000</p>
                        </div>
                    </div>
                    <div class="service-item wow fadeInUp border shadow-sm" data-wow-delay="0.2s">
                        <div class="service-img overflow-hidden border-bottom">
                            <a href="https://lynk.id/produk-ppt-skripsi">
                                <img
                                    src="/assets/cover-example.png"
                                    class="img-fluid"
                                    alt="PPT Skripsi Elegan"
                                />
                            </a>
                            <div class="fav-item d-flex align-items-center justify-content-between w-100">
                                <span class="badge bg-primary">PPT Skripsi</span>
                                <a href="javascript:void(0);" class="fav-icon border">
                                    <i class="ti ti-heart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="service-content border-0">
                            <h6 class="mb-1 text-truncate">
                                <a href="https://lynk.id/produk-ppt-skripsi" target="_blank">PPT Skripsi Elegan Pack</a>
                            </h6>
                            <p class="fs-14 mb-0 text-truncate">Paket template siap edit, profesional</p>
                            <p>Rp 35.000</p>
                        </div>
                    </div>
                    <div class="service-item wow fadeInUp border shadow-sm" data-wow-delay="0.2s">
                        <div class="service-img overflow-hidden border-bottom">
                            <a href="https://lynk.id/produk-ppt-skripsi">
                                <img
                                    src="/assets/cover-example.png"
                                    class="img-fluid"
                                    alt="PPT Skripsi Elegan"
                                />
                            </a>
                            <div class="fav-item d-flex align-items-center justify-content-between w-100">
                                <span class="badge bg-primary">PPT Skripsi</span>
                                <a href="javascript:void(0);" class="fav-icon border">
                                    <i class="ti ti-heart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="service-content border-0">
                            <h6 class="mb-1 text-truncate">
                                <a href="https://lynk.id/produk-ppt-skripsi" target="_blank">PPT Skripsi Elegan Pack</a>
                            </h6>
                            <p class="fs-14 mb-0 text-truncate">Paket template siap edit, profesional</p>
                            <p>Rp 35.000</p>
                        </div>
                    </div>
                    <div class="service-item wow fadeInUp border shadow-sm" data-wow-delay="0.2s">
                        <div class="service-img overflow-hidden border-bottom">
                            <a href="https://lynk.id/produk-ppt-skripsi">
                                <img
                                    src="/assets/cover-example.png"
                                    class="img-fluid"
                                    alt="PPT Skripsi Elegan"
                                />
                            </a>
                            <div class="fav-item d-flex align-items-center justify-content-between w-100">
                                <span class="badge bg-primary">PPT Skripsi</span>
                                <a href="javascript:void(0);" class="fav-icon border">
                                    <i class="ti ti-heart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="service-content border-0">
                            <h6 class="mb-1 text-truncate">
                                <a href="https://lynk.id/produk-ppt-skripsi" target="_blank">PPT Skripsi Elegan Pack</a>
                            </h6>
                            <p class="fs-14 mb-0 text-truncate">Paket template siap edit, profesional</p>
                            <p>Rp 35.000</p>
                        </div>
                    </div>
                    <div class="service-item wow fadeInUp border shadow-sm" data-wow-delay="0.2s">
                        <div class="service-img overflow-hidden border-bottom">
                            <a href="https://lynk.id/produk-ppt-skripsi">
                                <img
                                    src="/assets/cover-example.png"
                                    class="img-fluid"
                                    alt="PPT Skripsi Elegan"
                                />
                            </a>
                            <div class="fav-item d-flex align-items-center justify-content-between w-100">
                                <span class="badge bg-primary">PPT Skripsi</span>
                                <a href="javascript:void(0);" class="fav-icon border">
                                    <i class="ti ti-heart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="service-content border-0">
                            <h6 class="mb-1 text-truncate">
                                <a href="https://lynk.id/produk-ppt-skripsi" target="_blank">PPT Skripsi Elegan Pack</a>
                            </h6>
                            <p class="fs-14 mb-0 text-truncate">Paket template siap edit, profesional</p>
                            <p>Rp 35.000</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="removals">
                <div class="feature-slider owl-carousel nav-center">
                    <div class="service-item">
                        <div class="service-img">
                            <div class="img-slider owl-carousel nav-center">
                                <div class="slide-images">
                                    <a href="service-details.html">
                                        <img src="assets/img/services/service-01.jpg" class="img-fluid" alt="img" />
                                    </a>
                                </div>
                                <div class="slide-images">
                                    <a href="service-details.html">
                                        <img src="assets/img/services/service-02.jpg" class="img-fluid" alt="img" />
                                    </a>
                                </div>
                                <div class="slide-images">
                                    <a href="service-details.html">
                                        <img src="assets/img/services/service-03.jpg" class="img-fluid" alt="img" />
                                    </a>
                                </div>
                            </div>
                            <div class="fav-item d-flex align-items-center justify-content-between w-100">
                                <a href="javascript:void(0);" class="avatar avatar-md">
                                    <img src="assets/img/profiles/avatar-01.jpg" class="rounded-circle" alt="User" />
                                </a>
                                <a href="javascript:void(0);" class="fav-icon">
                                    <i class="ti ti-heart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="service-content">
                            <h6 class="mb-1 text-truncate"><a href="service-details.html">Backup & Recovery</a></h6>
                            <div class="d-flex align-items-center justify-content-between">
                                <p class="fs-14 mb-0"><i class="ti ti-star-filled text-warning me-1"></i>4.5 (254 Reviews)</p>
                                <small>From $350</small>
                            </div>
                        </div>
                    </div>
                    <div class="service-item">
                        <div class="service-img">
                            <div class="img-slider owl-carousel nav-center">
                                <div class="slide-images">
                                    <a href="service-details.html">
                                        <img src="assets/img/services/service-04.jpg" class="img-fluid" alt="img" />
                                    </a>
                                </div>
                                <div class="slide-images">
                                    <a href="service-details.html">
                                        <img src="assets/img/services/service-05.jpg" class="img-fluid" alt="img" />
                                    </a>
                                </div>
                                <div class="slide-images">
                                    <a href="service-details.html">
                                        <img src="assets/img/services/service-06.jpg" class="img-fluid" alt="img" />
                                    </a>
                                </div>
                            </div>
                            <div class="fav-item d-flex align-items-center justify-content-between w-100">
                                <a href="javascript:void(0);" class="avatar avatar-md">
                                    <img src="assets/img/profiles/avatar-01.jpg" class="rounded-circle" alt="User" />
                                </a>
                                <a href="javascript:void(0);" class="fav-icon">
                                    <i class="ti ti-heart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="service-content">
                            <h6 class="mb-1 text-truncate"><a href="service-details.html">Repairs & Upgrades</a></h6>
                            <div class="d-flex align-items-center justify-content-between">
                                <p class="fs-14 mb-0"><i class="ti ti-star-filled text-warning me-1"></i>4.2 (120 Reviews)</p>
                                <small>From $150</small>
                            </div>
                        </div>
                    </div>
                    <div class="service-item">
                        <div class="service-img">
                            <div class="img-slider owl-carousel nav-center">
                                <div class="slide-images">
                                    <a href="service-details.html">
                                        <img src="assets/img/services/service-07.jpg" class="img-fluid" alt="img" />
                                    </a>
                                </div>
                                <div class="slide-images">
                                    <a href="service-details.html">
                                        <img src="assets/img/services/service-08.jpg" class="img-fluid" alt="img" />
                                    </a>
                                </div>
                                <div class="slide-images">
                                    <a href="service-details.html">
                                        <img src="assets/img/services/service-09.jpg" class="img-fluid" alt="img" />
                                    </a>
                                </div>
                            </div>
                            <div class="fav-item d-flex align-items-center justify-content-between w-100">
                                <a href="javascript:void(0);" class="avatar avatar-md">
                                    <img src="assets/img/profiles/avatar-01.jpg" class="rounded-circle" alt="User" />
                                </a>
                                <a href="javascript:void(0);" class="fav-icon">
                                    <i class="ti ti-heart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="service-content">
                            <h6 class="mb-1 text-truncate"><a href="service-details.html">Setup & Configuration</a></h6>
                            <div class="d-flex align-items-center justify-content-between">
                                <p class="fs-14 mb-0"><i class="ti ti-star-filled text-warning me-1"></i>4.4 (300 Reviews)</p>
                                <small>From $200</small>
                            </div>
                        </div>
                    </div>
                    <div class="service-item">
                        <div class="service-img">
                            <div class="img-slider owl-carousel nav-center">
                                <div class="slide-images">
                                    <a href="service-details.html">
                                        <img src="assets/img/services/service-10.jpg" class="img-fluid" alt="img" />
                                    </a>
                                </div>
                                <div class="slide-images">
                                    <a href="service-details.html">
                                        <img src="assets/img/services/service-11.jpg" class="img-fluid" alt="img" />
                                    </a>
                                </div>
                                <div class="slide-images">
                                    <a href="service-details.html">
                                        <img src="assets/img/services/service-12.jpg" class="img-fluid" alt="img" />
                                    </a>
                                </div>
                            </div>
                            <div class="fav-item d-flex align-items-center justify-content-between w-100">
                                <a href="javascript:void(0);" class="avatar avatar-md">
                                    <img src="assets/img/profiles/avatar-01.jpg" class="rounded-circle" alt="User" />
                                </a>
                                <a href="javascript:void(0);" class="fav-icon">
                                    <i class="ti ti-heart"></i>
                                </a>
                            </div>
                        </div>
                        <div class="service-content">
                            <h6 class="mb-1 text-truncate"><a href="service-details.html">Troubleshooting & Diagnostics</a></h6>
                            <div class="d-flex align-items-center justify-content-between">
                                <p class="fs-14 mb-0"><i class="ti ti-star-filled text-warning me-1"></i>4.7 (280 Reviews)</p>
                                <small>From $250</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="text-center wow fadeInUp" data-wow-delay="0.2s">
                    <a href="/products" class="btn btn-linear-primary">Lihat Semua<i class="ti ti-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- /Popular Section -->

<!-- Work Section-->
<section class="section py-5">
    <div class="container">
        <div class="work-section bg-black m-0">
            <div class="row align-items-center bg-01">
                <div class="col-md-12 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="section-header text-center">
                        <h2 class="text-white">Cara <span class="text-linear-primary">Pixilio</span> Bekerja</h2>
                        <p class="text-light">
                            Temukan berbagai produk digital siap pakai yang mudah digunakan, informatif, dan cocok untuk kebutuhan
                            presentasi, desain, hingga pembelajaran.
                        </p>
                    </div>
                </div>
            </div>
            <div class="row gx-0 gy-4">
                <div class="col-lg-4 d-flex">
                    <div class="work-item text-center flex-fill">
                        <div class="mb-3">
                            <img src="assets/img/icons/work-01.svg" alt="img" />
                        </div>
                        <h6 class="text-white mb-2">1. Jelajahi Produk Digital</h6>
                        <p>
                            Kamu bisa cari ratusan produk digital dari berbagai kategori seperti PPT, Excel, buku edukasi, dan
                            lainnya.
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 d-flex">
                    <div class="work-item text-center flex-fill">
                        <div class="mb-3">
                            <img src="assets/img/icons/work-01.svg" alt="img" />
                        </div>
                        <h6 class="text-white mb-2">2. Beli Sekali, Pakai Selamanya</h6>
                        <p>Semua produk bisa langsung diunduh setelah pembayaran. Tanpa biaya bulanan atau langganan.</p>
                    </div>
                </div>
                <div class="col-lg-4 d-flex">
                    <div class="work-item work-03 text-center flex-fill">
                        <div class="mb-3">
                            <img src="assets/img/icons/work-03.svg" alt="img" />
                        </div>
                        <h6 class="text-white mb-2">3. Dukungan Cepat & Terpercaya</h6>
                        <p>Kalau ada kendala, kami siap bantu lewat chat WhatsApp dan email setiap hari.</p>
                    </div>
                </div>
            </div>
            <div class="work-bg1">
                <img src="assets/img/bg/work-bg-01.svg" class="img-fluid" alt="img" />
            </div>
            <div class="work-bg2">
                <img src="assets/img/bg/work-bg-02.svg" class="img-fluid" alt="img" />
            </div>
        </div>
    </div>
</section>
<!-- /Work Section -->
@endsection
        
