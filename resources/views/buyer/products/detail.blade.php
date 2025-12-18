@extends('partials.header')
@section('content')
<div class="breadcrumb-bar text-center">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-12">
                <h2 class="breadcrumb-title mb-2">PPT Skripsi Elegan Pack</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}"><i class="ti ti-home-2"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ url('/produk') }}">Produk</a></li>
                        <li class="breadcrumb-item active" aria-current="page">PPT Skripsi Elegan Pack</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="breadcrumb-bg">
            <img src="/assets/img/bg/breadcrumb-bg-01.png" class="breadcrumb-bg-1" alt="Background">
            <img src="/assets/img/bg/breadcrumb-bg-02.png" class="breadcrumb-bg-2" alt="Background">
        </div>
    </div>
</div>
<!-- /Breadcrumb -->

<div class="page-wrapper">
    <div class="content">
        <div class="container">
            <div class="row">
                <!-- Kolom Kiri -->
                <div class="col-xl-8">
                    <div class="card border-0">
                        <div class="card-body">
                            <!-- Judul & Info -->
                            <div class="service-head mb-2">
                                <div class="d-flex align-items-center justify-content-between flex-wrap">
                                    <h3 class="mb-2">PPT Skripsi Elegan Pack</h3>
                                    {{-- <span class="badge bg-info text-white mb-2">
                                        <i class="ti ti-star-filled me-1"></i>4.9 / 5 (255 Ulasan)
                                    </span> --}}
                                </div>
                                <div class="d-flex align-items-center justify-content-between flex-wrap mb-2">
                                    <div class="d-flex align-items-center flex-wrap">
                                        <p class="me-3 mb-2"><i class="ti ti-eye me-2"></i>3.050 kali dilihat</p>
                                        {{-- <p class="mb-2"><i class="ti ti-heart text-danger me-2"></i>Tambah ke Favorit</p> --}}
                                    </div>
                                    {{-- <div class="d-flex align-items-center flex-wrap">
                                        <a href="javascript:void(0);" class="me-3 mb-2"><i class="ti ti-share me-2"></i>Bagikan</a>
                                    </div> --}}
                                </div>
                            </div>

                            <!-- Slider Gambar Produk -->
                            <div class="service-wrap mb-4">
                                <div class="slider-wrap">
                                    <div class="owl-carousel service-carousel nav-center mb-3" id="large-img">
                                        <div class="service-img"><img src="/assets/cover-example.png" class="img-fluid w-50 mx-auto" alt="Gambar Produk"></div>
                                        <div class="service-img"><img src="/assets/cover-example.png" class="img-fluid w-50 mx-auto" alt="Gambar Produk"></div>
                                        <div class="service-img"><img src="/assets/cover-example.png" class="img-fluid w-50 mx-auto" alt="Gambar Produk"></div>
                                    </div>
                                    {{-- <a href="/assets/img/services/service-slider-01.jpg" data-fancybox="gallery" class="btn btn-white btn-sm view-btn">
                                        <i class="feather-image me-1"></i>Lihat Semua Gambar
                                    </a> --}}
                                </div>
                                <div class="owl-carousel slider-nav-thumbnails nav-center" id="small-img">
                                    <div><img src="/assets/cover-example.png" class="img-fluid border shadow-sm" alt="Thumbnail"></div>
                                    <div><img src="/assets/cover-example.png" class="img-fluid border shadow-sm" alt="Thumbnail"></div>
                                    <div><img src="/assets/cover-example.png" class="img-fluid border shadow-sm" alt="Thumbnail"></div>
                                </div>
                            </div>
                            <!-- /Slider -->

                            <!-- Deskripsi Produk -->
                            <div class="accordion service-accordion">
                                <div class="accordion-item mb-4">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button p-0" type="button" data-bs-toggle="collapse" data-bs-target="#deskripsi" aria-expanded="true">
                                            Deskripsi
                                        </button>
                                    </h2>
                                    <div id="deskripsi" class="accordion-collapse collapse show">
                                        <div class="accordion-body border-0 p-0 pt-3">
                                            <p>PPT Skripsi Elegan Pack adalah kumpulan template presentasi profesional dengan desain elegan, cocok untuk sidang skripsi, seminar, atau presentasi formal lainnya. Menggunakan kombinasi warna yang modern dan tipografi rapi, membantu Anda tampil percaya diri saat mempresentasikan ide.</p>
                                            <ul>
                                                <li>Desain elegan dan profesional</li>
                                                <li>Mudah diedit di Microsoft PowerPoint</li>
                                                <li>Dilengkapi ikon dan ilustrasi modern</li>
                                                <li>Format file PPTX</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                {{-- <!-- FAQ -->
                                <div class="accordion-item mb-0">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button p-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq" aria-expanded="false">
                                            Pertanyaan yang Sering Diajukan
                                        </button>
                                    </h2>
                                    <div id="faq" class="accordion-collapse collapse show">
                                        <div class="accordion-body border-0 p-0 pt-3">
                                            <div class="accordion" id="accordionfaq">
                                                <div class="accordion-item bg-light-200 mb-3">
                                                    <h2 class="accordion-header">
                                                        <button class="accordion-button bg-light-200" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true">
                                                            Apakah template ini bisa digunakan di Google Slides?
                                                        </button>
                                                    </h2>
                                                    <div id="faq1" class="accordion-collapse collapse show">
                                                        <div class="accordion-body">
                                                            <p>Ya, template ini dapat digunakan di Google Slides dengan impor file PPTX.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="accordion-item bg-light-200 mb-3">
                                                    <h2 class="accordion-header">
                                                        <button class="accordion-button bg-light-200 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false">
                                                            Apakah font sudah termasuk?
                                                        </button>
                                                    </h2>
                                                    <div id="faq2" class="accordion-collapse collapse">
                                                        <div class="accordion-body">
                                                            <p>Kami sertakan link download font gratis yang digunakan dalam template ini.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="accordion-item bg-light-200">
                                                    <h2 class="accordion-header">
                                                        <button class="accordion-button bg-light-200 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false">
                                                            Bagaimana cara mendapatkan file setelah membeli?
                                                        </button>
                                                    </h2>
                                                    <div id="faq3" class="accordion-collapse collapse">
                                                        <div class="accordion-body">
                                                            <p>Setelah pembayaran berhasil, file dapat diunduh langsung melalui akun Anda di bagian "Pesanan Saya".</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /FAQ --> --}}
                                <div class="accordion-item mb-0">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button p-0" type="button" data-bs-toggle="collapse" data-bs-target="#faq" aria-expanded="false">
                                            Pertanyaan
                                        </button>
                                    </h2>
                                    <div id="faq" class="accordion-collapse collapse show">
                                        <div class="accordion-body border-0 p-0 pt-3">
                                            <div class="accordion accordion-customicon1 faq-accordion" id="accordionfaq">
                                                <div class="accordion-item bg-light-200 mb-3">
                                                    <h2 class="accordion-header">
                                                        <button class="accordion-button bg-light-200 br-10 fs-16 fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="false">
                                                            Apakah template ini bisa digunakan di Google Slides?
                                                    </button>
                                                    </h2>
                                                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#accordionfaq">
                                                        <div class="accordion-body border-0 pt-0">
                                                            <p>Ya, template ini dapat digunakan di Google Slides dengan impor file PPTX.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="accordion-item bg-light-200 mb-3">
                                                    <h2 class="accordion-header">
                                                        <button class="accordion-button bg-light-200 br-10 fs-16 fw-medium collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false">
                                                            Apakah font sudah termasuk?
                                                        </button>
                                                    </h2>
                                                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#accordionfaq">
                                                        <div class="accordion-body border-0 pt-0">
                                                            <p>Kami sertakan link download font gratis yang digunakan dalam template ini.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="accordion-item bg-light-200 mb-3">
                                                    <h2 class="accordion-header">
                                                        <button class="accordion-button bg-light-200 br-10 fs-16 fw-medium collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false">
                                                            Bagaimana cara mendapatkan file setelah membeli?
                                                        </button>
                                                    </h2>
                                                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#accordionfaq">
                                                        <div class="accordion-body border-0 pt-0">
                                                            <p>Setelah pembayaran berhasil, file dapat diunduh langsung melalui akun Anda di bagian "Pesanan Saya".</p>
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

                <!-- Kolom Kanan -->
                <div class="col-xl-4 theiaStickySidebar">
                    <!-- Harga & Tombol -->
                    <div class="card border-0">
                        <div class="card-body">
                            <div class="border-bottom mb-3">
                                {{-- <p class="fs-16 mb-0">Harga</p>
                                <h3 class="mb-2">
                                    <span class="text-primary fw-bold">Rp50.000</span>
                                </h3>
                                <h4>
                                    <span class="text-muted text-decoration-line-through ms-2">Rp100.000</span>
                                </h4> --}}
                                <div class="d-flex align-items-center">
                                    <div class="mb-3">											
                                        <p class="fs-14 mb-0">Harga</p>
                                        <h4><span class="display-6 fw-bold text-primary">Rp50.000</span><span class="text-decoration-line-through text-default">Rp100.000</span></h4>
                                    </div>
                                </div>
                            </div>
                            <a href="/checkout/18b77dc8-f6b3-4f8c-b2c3-2ed4822391cd/" class="btn btn-lg btn-linear-primary w-100 mb-3">
                                <i class="ti ti-credit-card me-2"></i> Beli Sekarang
                            </a>
                            <a href="javascript:void(0);" class="btn btn-lg btn-outline-light w-100">
                                <i class="ti ti-shopping-cart me-2"></i> Tambah ke Keranjang
                            </a>
                        </div>
                    </div>

                    <!-- Informasi Penjual -->
                    <div class="card border-0 mt-3">
                        <div class="card-body">
                            <h4 class="mb-3">Penjual</h4>
                            <div class="provider-info text-center bg-light p-3 mb-3">
                                <div class="avatar avatar-xl mb-3">
                                    <img src="/assets/img/profiles/avatar-02.jpg" alt="Penjual" class="img-fluid rounded-circle">
                                </div>
                                <h5>Toko Digital Kreatif</h5>
                                <p class="fs-14 text-muted">Bergabung sejak 2023</p>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="javascript:void(0);" class="btn btn-dark btn-lg w-50 me-1"><i class="ti ti-mail me-2"></i> Hubungi</a>
                                <a href="javascript:void(0);" class="btn btn-light btn-lg w-50"><i class="ti ti-message me-2"></i> Chat</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Kolom Kanan -->
            </div>
        </div>
    </div>
</div>
@endsection
