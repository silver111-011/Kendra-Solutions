<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kendra Solutions (T) Ltd</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Poppins', sans-serif;
    }

    .btn-primary {
        background-color: #0B3C5D;
        border: none;
    }
    .btn-primary:hover {
        background-color: #082F49;
    }
    @media (max-width: 768px) {
    footer.fixed-bottom {
        position: static;
    }

    body {
        padding-bottom: 0;
    }
}
   footer a:hover {
        text-decoration: underline;
        color: #ffc107;
    }
</style>

</head>

<body>
<nav class="navbar navbar-expand-lg navbar-dark" style="background:#0B3C5D">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">Kendra Solutions</a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="/services">Services</a></li>
                <li class="nav-item">
                    <a class="btn btn-warning text-dark ms-2" href="/contact">
                        Book Consultation
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>



<div class="container my-5">
    @yield('content')
</div>
<footer class="bg-dark text-white pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row">

            <!-- About Company -->
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold">Kendra Solutions (T) Ltd</h5>
                <p class="small">
                    <strong>People First, Business Always.</strong><br>
                    We provide strategic Human Capital and HR Advisory solutions
                    that help organizations build compliant, productive,
                    and high-performing teams.
                </p>
            </div>

            <!-- Services -->
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold">Our Services</h5>
                <ul class="list-unstyled small">
                    <li>Recruitment & Talent Acquisition</li>
                    <li>Performance Management</li>
                    <li>HR Advisory & Policy Development</li>
                    <li>Payroll & Outsourcing</li>
                    <li>Training & Team Building</li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold">Contact Information</h5>
                <p class="small mb-1">
                    <i class="bi bi-envelope"></i> info@kendrasolutions.co.tz
                </p>
                <p class="small mb-1">
                    <i class="bi bi-telephone"></i> +255 XXX XXX XXX
                </p>
                <p class="small">
                    <i class="bi bi-geo-alt"></i> Tanzania
                </p>
            </div>

        </div>

        <hr class="border-secondary">

        <div class="text-center small">
            © {{ date('Y') }} Kendra Solutions (T) Ltd. All Rights Reserved.
        </div>
    </div>
</footer>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
