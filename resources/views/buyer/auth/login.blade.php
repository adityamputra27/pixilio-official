@extends('buyer.auth.layout')
@section('content')
<form action="index.html">
    <div class="d-flex flex-column justify-content-center">
        <div class="card p-sm-4 my-5">
            <div class="card-body">
                <div class="text-center mb-3">
                    <h3 class="mb-2">Masuk</h3>
                    <p>Silahkan isi form berikut untuk memulai sesi Anda.</p>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email :</label>
                    <input type="text" class="form-control">
                </div>
                <div class="mb-3">
                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                        <label class="form-label">Password</label>
                        <a href="forgot-password.html" class="text-primary fw-medium text-decoration-underline mb-1 fs-14">Lupa Password?</a>
                    </div>
                    <input type="password" class="form-control">
                </div>
                <div class="mb-3">
                    <div class="d-flex align-items-center justify-content-between flex-wrap row-gap-2">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="" id="remember_me">
                            <label class="form-check-label" for="remember_me">
                                Ingat Saya?
                            </label>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-lg btn-linear-primary w-100">Masuk sekarang</button>
                </div>
                <div class="d-flex justify-content-center">
                    <p>Belum punya akun? <a href="/register" class="text-primary"> Daftar disini</a></p>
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