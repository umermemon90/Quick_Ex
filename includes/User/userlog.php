<?php
session_start();
include __DIR__ . "/../Admin/connection.php";
?>
<?php

$error = "";

if (isset($_POST['btnloginuser'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if user exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['user_logged_in'] = true;
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['user_id'] = $row['id'];
            header("Location: /QuickEx/index.php");
            exit();
        } else {
            $error = "Password is incorrect!";
        }
    } else {
        $error = "User not found! Please register first.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>User Login - QuickEx</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="../../assets/img/favicon-logo.png" rel="icon">
    <link href="../../assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="../../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="../../assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="../../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="../../assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="../../assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="../../assets/css/main.css" rel="stylesheet">

    <style>
        .login-card {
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
</head>

<body class="contact-page">

    <!-- Header -->
    <?php include("../header-and-navbar.php"); ?>

    <main class="main">

        <!-- Page Title -->
        <div class="page-title dark-background" data-aos="fade"
            style="background-image: url(../../assets/img/page-title-bg.jpg);">
            <div class="container position-relative mt-5">
                <h1>User Login</h1>
                <p>Access your user profile and track courier operations.</p>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="../../index.php">Home</a></li>
                        <li class="current">User Login</li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Admin Login Form Section -->
        <section class="login section">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-8 col-lg-6">

                        <div class="card shadow-lg p-4 login-card">

                            <!-- userlogin top-icon Section -->
                            <div class="text-center mb-4">
                                <div class="d-flex justify-content-center align-items-center gap-3 mb-4 courier-flow">
                                    <div class="text-center">
                                        <div class="icon-circle">
                                            <i class="fa-solid fa-shield"></i>
                                        </div>
                                        <small class="text-muted d-block mt-1">Secure</small>
                                    </div>

                                    <div class="flow-line"></div>

                                    <div class="text-center">
                                        <div class="icon-circle-big">
                                            <i class="fa-solid fa-user"></i>
                                        </div>
                                        <small class="text-muted d-block mt-1">User</small>
                                    </div>

                                    <div class="flow-line"></div>

                                    <div class="text-center">
                                        <div class="icon-circle">
                                            <i class="fa-solid fa-circle-check"></i>
                                        </div>
                                        <small class="text-muted d-block mt-1">Access</small>
                                    </div>
                                </div>

                                <h4 class="fw-semibold">Welcome User</h4>
                                <p class="text-muted small">Login to QuickEx</p>
                            </div>
                            <!-- userlogin top-icon Section -->

                            <?php if (!empty($error)): ?>
                                <div class="alert alert-danger">
                                    <?= htmlspecialchars($error) ?>
                                </div>
                            <?php endif; ?>

                            <!-- Login Form -->
                            <form action="" method="POST">

                                <!-- Email -->
                                <div class="form-floating mb-3">
                                    <input type="email" name="email" class="form-control" id="email" placeholder="Email"
                                        required>
                                    <label for="email"><i class="bi bi-envelope me-2"></i>Email Address</label>
                                </div>

                                <!-- Password -->
                                <div class="form-floating mb-3 position-relative">
                                    <input type="password" name="password" class="form-control pe-5" id="password"
                                        placeholder="Password" required>
                                    <label for="password"><i class="bi bi-lock me-2"></i>Password</label>

                                    <span class="position-absolute top-50 end-0 translate-middle-y me-3"
                                        style="cursor: pointer;" onclick="togglePassword()">
                                        <i class="bi bi-eye" id="toggleIcon"></i>
                                    </span>
                                </div>

                                <!-- Submit -->
                                <button type="submit" class="btn btn-primary w-100 fw-semibold" name="btnloginuser">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                                </button>

                            </form>

                        </div>

                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <?php include("../footer.php"); ?>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="../../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/vendor/php-email-form/validate.js"></script>
    <script src="../../assets/vendor/aos/aos.js"></script>
    <script src="../../assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="../../assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="../../assets/vendor/swiper/swiper-bundle.min.js"></script>

    <!-- Main JS File -->
    <script src="../../assets/js/main.js"></script>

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