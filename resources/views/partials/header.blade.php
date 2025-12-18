<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>Pixilio Digital ID</title>
        <link rel="shortcut icon" type="image/x-icon" href="/assets/img/logo-small.png" />
        <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/plugins/tabler-icons/tabler-icons.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/plugins/owlcarousel/owl.carousel.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/plugins/intltelinput/css/intlTelInput.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/plugins/intltelinput/css/demo.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/feather.css') }}" />
        <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
    </head>
    <body>
        <!-- Header -->
        <header class="header header-new">
            <div class="container">
                <nav class="navbar navbar-expand-lg header-nav">
                    <div class="navbar-header">
                        <a id="mobile_btn" href="javascript:void(0);">
                            <span class="bar-icon">
                                <span></span>
                                <span></span>
                                <span></span>
                            </span>
                        </a>
                        <a href="/" class="navbar-brand logo">
                            <img src="/assets/img/logo-primary2.png" class="img-fluid" alt="Logo" />
                        </a>
                        <a href="/" class="navbar-brand logo-small">
                            <img src="/assets/img/logo-small.png" class="img-fluid" alt="Logo" />
                        </a>
                    </div>
                    <div class="main-menu-wrapper">
                        <div class="menu-header">
                            <a href="/" class="menu-logo">
                                <img src="/assets/img/logo-primary2.png" class="img-fluid" alt="Logo" />
                            </a>
                            <a id="menu_close" class="menu-close" href="javascript:void(0);"> <i class="fas fa-times"></i></a>
                        </div>
                        <ul class="main-nav align-items-lg-center">
                            <li class="active">
                                <a href="{{ url('/') }}">Beranda</a>
                            </li>
                            <li class="has-submenu">
								<a href="javascript:void(0);">Kategori <i class="fas fa-chevron-down"></i></a>
								<ul class="submenu">
									<li><a class="" href="{{ url('/kategori/ppt-skripsi') }}">📄 PPT Skripsi</a></li>
                                    <li><a class="" href="{{ url('/kategori/template-cv') }}">👤 Template CV</a></li>
                                    <li><a class="" href="{{ url('/kategori/excel-tools') }}">📊 Excel Tools</a></li>
                                    <li><a class="" href="{{ url('/kategori/buku-digital') }}">📚 Buku Digital</a></li>
                                    <li><a class="" href="{{ url('/kategori/animasi') }}">🎬 Animasi</a></li>
                                    <li><a class="" href="{{ url('/categories') }}">+ Lihat Semua</a></li>
								</ul>
							</li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/products') }}">Lihat Produk</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/login') }}">Daftar Affiliate</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/faq') }}">Bantuan</a>
                            </li>
                        </ul>
                    </div>
                    <ul class="nav header-navbar-rht">
						<li class="nav-item">
							<a class="nav-link header-reg" href="/register">Register</a>
						</li>
						<li class="nav-item">
							<a class="nav-link header-login" href="/login"><i class="fa-regular fa-circle-user me-2"></i>Login</a>
						</li>
                        <li class="nav-item position-relative">
                            <a class="nav-link" href="{{ url('/cart') }}">
                                <i class="fa fa-shopping-cart fa-lg"></i>
                                <span class="badge bg-danger text-white position-absolute top-0 start-100 translate-middle badge-cart-count" style="font-size: 10px; padding: 3px 6px;">
                                    {{ $cartCount ?? 0 }}
                                </span>
                            </a>
                        </li>
					</ul>
                </nav>
            </div>
        </header>
        @yield('content')
        @include('partials.footer')