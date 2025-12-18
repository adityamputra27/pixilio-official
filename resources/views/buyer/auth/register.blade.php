@extends('buyer.auth.layout')
@section('content')
<form action="login.html">
    <div class="d-flex flex-column justify-content-center">
        <div class="card p-sm-4 my-5">
            <div class="card-body">
                <div class="text-center mb-3">
                    <h3 class="mb-2">Daftar Akun</h3>
                    <p>Silahkan isi form berikut untuk proses daftar akun</p>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap :</label>
                    <input type="text" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email :</label>
                    <input type="email" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor Telepon :</label>
                    <input class="form-control" id="phone" name="phone" type="text">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password :</label>
                    <input type="password" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password :</label>
                    <input type="password" class="form-control">
                </div>
                <div class="mb-3">
                    <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="" id="remember_me">
                            <label class="form-check-label" for="remember_me">
                                Saya setuju dengan <a href="javascript:void(0);" class="text-primary text-decoration-underline">Cara penggunaan</a> & <a href="javascript:void(0);" class="text-primary text-decoration-underline">Kebijakan privasi</a>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-lg btn-linear-primary w-100">Daftar Sekarang</button>
                </div>
                <div class=" d-flex justify-content-center">
                    <p>Sudah punya akun? <a href="/login" class="text-primary">Masuk disini</a></p>
                </div>
            </div>
            <div>
                <img src="assets/img/bg/authentication-bg.png" class="bg-left-top" alt="Img">
                <img src="assets/img/bg/authentication-bg.png" class="bg-right-bottom" alt="Img">
            </div>
        </div>						
    </div>
</form>
@endsection