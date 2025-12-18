@extends('partials.header')
@section('content')
<div class="breadcrumb-bar text-center">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-12">
                <h2 class="breadcrumb-title mb-2">Lihat Produk</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="index.html"><i class="ti ti-home-2"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Lihat Produk</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="breadcrumb-bg">
            <img src="/assets/img/bg/breadcrumb-bg-01.png" class="breadcrumb-bg-1" alt="Img">
            <img src="/assets/img/bg/breadcrumb-bg-02.png" class="breadcrumb-bg-2" alt="Img">
        </div>
    </div>
</div>
<!-- /Breadcrumb -->

<!-- Page Wrapper -->
    <div class="page-wrapper">
    <div class="content">
        <div class="container">
            <div class="row">
                {{-- <div class="col-xl-3 col-lg-4 theiaStickySidebar">
                    <div class="card mb-4 mb-lg-0">
                        <div class="card-body">
                            <form action="search.html">
                                <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                                    <h5><i class="ti ti-filter-check me-2"></i>Filter Pencarian</h5>
                                    <a href="javascript:void(0);">Reset</a>
                                </div>
                                <div class="mb-3 pb-3 border-bottom">
                                    <label class="form-label">Cari Produk :</label>
                                    <input type="text" class="form-control" placeholder="ketik disini...">
                                </div>
                                <div class="accordion border-bottom mb-3">
                                    <div class="accordion-item mb-3">
                                        <div class="accordion-header" id="accordion-headingThree">
                                            <div class="accordion-button p-0 mb-3" data-bs-toggle="collapse" data-bs-target="#accordion-collapseThree" aria-expanded="true" aria-controls="accordion-collapseThree" role="button">
                                                Semua Kategori
                                            </div>
                                        </div>
                                        <div id="accordion-collapseThree" class="accordion-collapse collapse show" aria-labelledby="accordion-headingThree">
                                            <div class="content-list mb-3" id="fill-more">
                                                <div class="form-check mb-2" >								
                                                    <label class="form-check-label">
                                                        <input class="form-check-input" type="checkbox" checked>
                                                        Semua
                                                    </label>
                                                </div>
                                                <div class="form-check mb-2">								
                                                    <label class="form-check-label">
                                                        <input class="form-check-input" type="checkbox">
                                                        📄 PPT Skripsi
                                                    </label>
                                                </div>
                                                <div class="form-check mb-2">								
                                                    <label class="form-check-label">
                                                        <input class="form-check-input" type="checkbox">
                                                        👤 Template CV
                                                    </label>
                                                </div>
                                                <div class="form-check mb-2">								
                                                    <label class="form-check-label">
                                                        <input class="form-check-input" type="checkbox">
                                                        📊 Excel Tools
                                                    </label>
                                                </div>
                                                <div class="form-check mb-2">								
                                                    <label class="form-check-label">
                                                        <input class="form-check-input" type="checkbox">
                                                        📚 Buku Digital
                                                    </label>
                                                </div>
                                                <div class="form-check mb-2">								
                                                    <label class="form-check-label">
                                                        <input class="form-check-input" type="checkbox">
                                                        🎬 Animasi
                                                    </label>
                                                </div>
                                            </div>
                                        </div>										
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-dark w-100">Cari Sekarang</button>
                            </form>
                        </div>
                    </div>
                </div> --}}
                <div class="col-lg-12">
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                        <h5><span class="text-primary">11 Produk</span> Tersedia</h5>
                        <div class="d-flex align-items-center">
                            <span class="text-dark me-2">Sortir</span>
                            <div class="dropdown me-2">
                                <a href="javascript:void(0);" class="dropdown-toggle bg-light-300 " data-bs-toggle="dropdown">
                                    Harga Rendah ke Tinggi
                                </a>
                                <div class="dropdown-menu">
                                    <a href="javascript:void(0);" class="dropdown-item active">Harga Rendah ke Tinggi</a>
                                    <a href="javascript:void(0);" class="dropdown-item">Harga Tinggi ke Rendah</a>
                                </div>
                            </div>
                            {{-- <a href="services-grid.html" class="tags d-flex justify-content-center align-items-center bg-primary rounded me-2"><i class="ti ti-layout-grid"></i></a> --}}
                            <a href="#" class="btn btn-linear-primary d-flex align-items-center"><i class="ti ti-filter-check me-2"></i> Filter Pencarian</a>
                        </div>
                    </div>
                    <div class="row justify-content-center align-items-center">
                        @for ($i = 0; $i < 50; $i++)
                        <div class="col-md-2">
                            <div class="card p-0 shadow-sm border">
                                <div class="card-body p-0">
                                    <div class="img-sec w-100 border-bottom">
                                        <a href="service-details.html"><img src="/assets/cover-example.png" class="img-fluid rounded-top w-100" alt="img"></a>
                                        <div class="image-tag d-flex justify-content-end align-items-center">
                                            <span class="trend-tag bg-primary">PPT Skripsi</span>
                                            <a href="javascript:void(0);" class="fav-icon like-icon border">
                                                <i class="fa fa-shopping-cart"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="service-content border-0 p-">
                                        <h6 class="mb-1 text-truncate">
                                            <a href="/products/18b77dc8-f6b3-4f8c-b2c3-2ed4822391cd/detail">PPT Skripsi Elegan Pack</a>
                                        </h6>
                                        <p class="fs-14 mb-0 text-truncate">Paket template siap edit, profesional</p>
                                        <p class="fw-bold mt-2">Rp 35.000</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>
                    <nav aria-label="Page navigation">
                        <ul class="paginations d-flex justify-content-center align-items-center">
                            <li class="page-item me-3">
                            <a class="page-link"><i class="ti ti-arrow-left me-2"></i>Prev</a>
                            </li>
                            <li class="page-item me-2"><a class="page-link-1 active d-flex justify-content-center align-items-center " href="javascript:void(0);">1</a></li>
                            <li class="page-item me-2"><a class="page-link-1 d-flex justify-content-center align-items-center " href="javascript:void(0);">2</a></li>
                            <li class="page-item me-3"><a class="page-link-1 d-flex justify-content-center align-items-center " href="javascript:void(0);">3</a></li>
                            <li class="page-item ">
                            <a class="page-link" href="javascript:void(0);">Next<i class="ti ti-arrow-right ms-2"></i></a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    </div>
    <!-- /Page Wrapper -->
@endsection