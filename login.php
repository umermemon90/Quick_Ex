<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Login - QuickEx</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="assets/img/favicon-logo.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="assets/css/main.css" rel="stylesheet">

</head>

<style>
    .register-card {
        border-radius: 12px;
        border: none;
    }

    .icon-circle {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: #0d6efd;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .flow-line {
        width: 40px;
        height: 2px;
        background: #dee2e6;
    }

    .form-floating>.form-control {
        border-radius: 8px;
    }

    @media (max-width: 576px) {
        .courier-flow {
            flex-direction: column;
        }

        .flow-line {
            width: 2px;
            height: 25px;
        }
    }
</style>

<body class="contact-page">

    <?php include("./includes/header-and-navbar.php") ?>

    <main class="main">

        <!-- Login Page Title -->
        <div class="page-title dark-background" data-aos="fade"
            style="background-image: url(assets/img/page-title-bg.jpg);">
            <div class="container position-relative mt-5">
                <h1>Login</h1>
                <p>Esse dolorum voluptatum ullam est sint nemo et est ipsa porro placeat quibusdam quia assumenda
                    numquam molestias.</p>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li class="current">login</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- End Page Title -->

        <!-- Login Options Section -->
        <section class="login section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row justify-content-center gy-4">

                    <!-- Admin Login Card -->
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card shadow-lg p-4 register-card text-center h-100">

                            <div class="icon-circle mb-3 mx-auto">
                                <i class="fa-solid fa-user-gear"></i>
                            </div>

                            <h3 class="fw-semibold">Admin Login</h3>
                            <p class="text-muted small mb-3">
                                Access the administrative panel to manage the system, users, and all courier operations.
                            </p>

                            <a href="./includes/Admin/adminlog.php" class="btn btn-primary fw-semibold">
                                Go to Admin Login
                            </a>

                        </div>
                    </div>

                    <!-- Agent Login Card -->
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card shadow-lg p-4 register-card text-center h-100">

                            <div class="icon-circle mb-3 mx-auto">
                                <i class="fa-solid fa-user-secret"></i>
                            </div>

                            <h3 class="fw-semibold">Agent Login</h3>
                            <p class="text-muted small mb-3">
                                Login as an agent to manage deliveries, track parcels, and update courier statuses.
                            </p>

                            <a href="./includes/Agent/agentlog.php" class="btn btn-primary fw-semibold">
                                Go to Agent Login
                            </a>

                        </div>
                    </div>

                    <!-- User Login Card -->
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card shadow-lg p-4 register-card text-center h-100">

                            <div class="icon-circle mb-3 mx-auto">
                                <i class="fa-solid fa-user"></i>
                            </div>

                            <h3 class="fw-semibold">User Login</h3>
                            <p class="text-muted small mb-3">
                                Customers can login to track parcels, create shipments, and manage their accounts.
                            </p>

                            <a href="./includes/User/userlog.php" class="btn btn-primary fw-semibold">
                                Go to User Login
                            </a>

                        </div>
                    </div>

                </div>

            </div>

        </section>


    </main>

    <?php include("./includes/footer.php") ?>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

    <!-- Main JS File -->
    <script src="assets/js/main.js"></script>

    <script>
        function togglePassword() {
            const password = document.getElementById("password");
            const icon = document.getElementById("toggleIcon");

            if (password.type === "password") {
                password.type = "text";
                icon.classList.remove("bi-eye");
                icon.classList.add("bi-eye-slash");
            } else {
                password.type = "password";
                icon.classList.remove("bi-eye-slash");
                icon.classList.add("bi-eye");
            }
        }
    </script>

</body>

</html>