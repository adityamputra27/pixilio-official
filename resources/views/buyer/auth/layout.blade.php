<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Pixilio Digital ID</title>
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/logo-small.png" />
	<link rel="stylesheet" href="assets/css/animate.css">
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/plugins/tabler-icons/tabler-icons.css">
	<link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
	<link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">
	<link rel="stylesheet" href="assets/css/style.css">
	<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="authentication-page ">
	<div class="d-flex justify-content-between vh-100 overflow-auto flex-column">
        <div class="authentication-header">
            <div class="container">
                <div class="col-md-12">
                    <a href="/">
                        <div class="text-center">
                            <img src="assets/img/logo-primary2.png" width="300" alt="logo">
                        </div>
                    </a>
                </div>
            </div>
        </div>	
        <div class="main-wrapper">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-5 mx-auto">
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-copyright  bg-transparent">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <p>© 2025 Pixilio. Semua Hak Dilindungi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
	<div class="xb-cursor tx-js-cursor">
        <div class="xb-cursor-wrapper">
            <div class="xb-cursor--follower xb-js-follower"></div>
        </div>
    </div>
	<script src="assets/js/jquery-3.7.1.min.js"></script>
	<script src="assets/js/bootstrap.bundle.min.js"></script>
	<script src="assets/js/script.js"></script>
</body>
</html>
