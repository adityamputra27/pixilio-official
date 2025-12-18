@extends('partials.header')
@section('content')
<div class="breadcrumb-bar text-center">
	<div class="container">
		<div class="row">
			<div class="col-md-12 col-12">
				<h2 class="breadcrumb-title mb-2">Checkout</h2>
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb justify-content-center mb-0">
						<li class="breadcrumb-item"><a href="index.html"><i class="ti ti-home-2"></i></a></li>
						<li class="breadcrumb-item active" aria-current="page">Checkout</li>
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
<div class="page-wrapper">
	<div class="content">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="row">
						<div class="col-lg-6">
							<h5 class="pay-title">Metode Pembayaran</h5>
							<div class="row g-3">
								<div class="col-lg-6">
									<div>
										<input type="radio" class="btn-check" name="btnradio" id="btnradio1"  checked>
										<label class="btn  btn-check-label bg-light-500 w-100 d-flex justify-content-between align-items-center" for="btnradio1">
											<span class="d-flex align-items-center"><span class="check-outer me-2"><i></i></span>
                                                <img src="https://www.svgrepo.com/show/266069/bank-transfer.svg" class="me-3 ms-2" width="50" alt="">
                                                BANK TRANSFER
                                            </span>
										</label>
									</div>
								</div>
                                <div class="col-lg-6">
									<div>
										<input type="radio" class="btn-check" name="btnradio" id="btnradio3">
										<label class="btn  btn-check-label bg-light-500 w-100 d-flex justify-content-between align-items-center" for="btnradio3">
											<span class="d-flex align-items-center py-3"><span class="check-outer me-2"><i></i></span>
                                                <img src="https://iconape.com/wp-content/files/yh/207674/svg/207674.svg" class="me-3 ms-2" width="100" alt="">
                                                MIDTRANS
                                            </span>
										</label>
									</div>
								</div>
								<div class="col-lg-6">
									<div>
										<input type="radio" class="btn-check" name="btnradio" id="btnradio2" disabled>
										<label class="btn btn-check-label bg-light-500 w-100 d-flex justify-content-between align-items-center" for="btnradio2">
											<span class="d-flex align-items-center"><span class="check-outer me-2"><i></i></span>
                                                <img src="https://www.svgrepo.com/show/508716/paypal.svg" class="me-3 ms-2" width="50" alt="">
                                                PAYPAL
                                            </span>
										</label>
									</div>
								</div>
								<div class="col-lg-12">
                                    <h5 class="mb-3 mt-3">Data Pribadi</h5>
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap :</label>
                                        <input type="text" class="form-control" name="name" placeholder="John Doe">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Email :</label>
                                        <input type="email" class="form-control" name="email" placeholder="example@email.com">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nomor Telepon :</label>
                                        <input type="text" class="form-control" name="phone" placeholder="+62 812 3456 7890">
                                    </div>
                                    {{-- <div class="mb-3">
                                        <label class="form-label">Address</label>
                                        <input type="text" class="form-control" name="address" placeholder="Jl. Contoh No. 123">
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">City</label>
                                            <input type="text" class="form-control" name="city" placeholder="Jakarta">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Postal Code</label>
                                            <input type="text" class="form-control" name="postal_code" placeholder="12345">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Country</label>
                                        <input type="text" class="form-control" name="country" placeholder="Indonesia">
                                    </div> --}}
                                </div>
							</div>
						</div>			
						<div class="col-lg-6">
							<h5 class="pay-title">Ringkasan Item</h5>
							<div class="summary-box">
								<div class="booking-info">
									<div class="service-book mb-3">
										<div class="service-book-img">
											<img src="/assets/cover-example.png" alt="img">
										</div>
										<div class="serv-profile">
											<span class="badge badge-primary">PPT Skripsi</span>
											<h2 class="mb-1">PPT Skripsi Elegan Pack</h2>
											<p class="fs-14 mb-2">PPT Skripsi Elegan Pack adalah kumpulan template presentasi profesional...</p>
                                            <div class="d-flex justify-content-between align-items-center border-top pt-2 mt-2" style="font-size: 14px;">
                                                <div><strong>Qty:</strong> 2</div>
                                                <div><strong>Harga:</strong> Rp 50.000</div>
                                                <div><strong>Subtotal:</strong> Rp 100.000</div>
                                            </div>
										</div>
									</div>
								</div>
								<div class="booking-summary">
									<ul class="booking-date">
										<li>Tanggal dan Waktu <span>08 Agustus 2025 22.05 WIB</span></li>
										<li>Admin <span>PIXILIO DIGITAL ID</span></li>
									</ul>
									{{-- <ul class="booking-date"> --}}
										{{-- <li>Subtotal <span>$150.00</span></li> --}}
										{{-- <li>Coupoun Discount <span>$5.00</span></li> --}}
									{{-- </ul> --}}
									<div class="booking-total">
										<ul class="booking-total-list">
											<li>
												<span>Grand Total</span>
												<span class="total-cost">Rp. 100.000</span>
											</li>
										</ul>
									</div>
								</div>
							</div>		
							{{-- <div class="booking-coupon">
								<div class="form-group w-100">
									<div class="coupon-icon">
										<input type="text" class="form-control" placeholder="Coupon Code">
										<span><img src="/assets/img/icons/coupon-icon.svg" alt="image"></span>
									</div>
								</div>
								<div class="form-group">
									<button  class="btn btn-dark">Apply</button>
								</div>	
							</div> --}}
                            <div class="booking-coupon">
								<div class="form-group w-100">
									<div class="coupon-icon me-0">
										<input type="text" class="form-control" placeholder="Kode Referral">
										<span><img src="/assets/img/icons/coupon-icon.svg" alt="image"></span>
									</div>
								</div>
								{{-- <div class="form-group">
									<button  class="btn btn-dark">Terapkan</button>
								</div>	 --}}
							</div>
							<div class="booking-pay mt-3">
								<a href="booking-success.html" class="btn btn-linear-primary py-3 w-100">Lanjutkan</a>
							</div>						
						</div>				
					</div>						
				</div>
			</div>
		</div>
	</div>
</div>
@endsection