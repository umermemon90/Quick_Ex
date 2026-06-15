<?php
session_start();
include "includes/Admin/connection.php";

$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btnregister'])) {
    $name = trim($_POST['username'] ?? '');
    $email = trim($_POST['useremail'] ?? '');
    $password = $_POST['userpassword'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        $msg = "All fields are required!";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $msg = "Email already registered! Please login.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, created_at) VALUES (?, ?, ?, NOW())");
            $stmt->bind_param("sss", $name, $email, $hashed_password);

            if ($stmt->execute()) {
                header("Location: /QuickEx/includes/User/userlog.php");
                exit();
            } else {
                $msg = "Error: " . $stmt->error;
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Sign Up - QuickEx</title>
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

<body class="contact-page">

    <?php include("./includes/header-and-navbar.php") ?>

    <main class="main">

        <!-- Page Title -->
        <div class="page-title dark-background" data-aos="fade"
            style="background-image: url(assets/img/page-title-bg.jpg);">
            <div class="container position-relative">
                <h1>Sign Up</h1>
                <p>Esse dolorum voluptatum ullam est sint nemo et est ipsa porro placeat quibusdam quia assumenda
                    numquam molestias.</p>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="index.php">Home</a></li>
                        <li class="current">Sign up</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- SignUp Section -->
        <section class="contact section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4">

                    <div class="col-lg-12">
                        <div class="row justify-content-center">
                            <div class="col-12 col-md-10 col-lg-7">

                                <div class="card shadow-lg p-4 register-card">

                                    <!-- reister page top-icon Section -->
                                    <div class="text-center mb-4">

                                        <div class="d-flex justify-content-center align-items-center gap-3 mb-4 courier-flow">
                                            <div class="text-center">
                                                <div class="icon-circle">
                                                    <i class="bi bi-person-plus"></i>
                                                </div>
                                                <small class="text-muted d-block mt-1">Register</small>
                                            </div>

                                            <div class="flow-line"></div>

                                            <div class="text-center">
                                                <div class="icon-circle">
                                                    <i class="bi bi-shield-check"></i>
                                                </div>
                                                <small class="text-muted d-block mt-1">Secure</small>
                                            </div>

                                            <div class="flow-line"></div>

                                            <div class="text-center">
                                                <div class="icon-circle">
                                                    <i class="bi bi-check2-circle"></i>
                                                </div>
                                                <small class="text-muted d-block mt-1">Access</small>
                                            </div>

                                        </div>

                                        <h4 class="fw-semibold">Create Your Account</h4>
                                        <p class="text-muted small">Join our Courier Management System</p>
                                    </div>
                                    <!-- reister page top-icon Section ends -->

                                    <?php if (!empty($msg)): ?>
                                        <div class="alert alert-danger"><?= htmlspecialchars($msg) ?></div>
                                    <?php endif; ?>

                                    <!-- Registration Form -->
                                    <form action="" method="POST">

                                        <!-- Username -->
                                        <div class="form-floating mb-3">
                                            <input type="text" name="username" class="form-control" id="username"
                                                placeholder="Username" required>
                                            <label for="username"><i
                                                    class="bi bi-person-badge me-2"></i>Username</label>
                                        </div>

                                        <!-- Email -->
                                        <div class="form-floating mb-3">
                                            <input type="email" name="useremail" class="form-control" id="email"
                                                placeholder="Email" required>
                                            <label for="email"><i class="bi bi-envelope me-2"></i>Email Address</label>
                                        </div>

                                        <!-- Password -->
                                        <div class="form-floating mb-3 position-relative">
                                            <input type="password" name="userpassword" class="form-control pe-5"
                                                id="password" placeholder="Password" required>
                                            <label for="password"><i class="bi bi-lock me-2"></i>Password</label>

                                            <span class="position-absolute top-50 end-0 translate-middle-y me-3"
                                                style="cursor: pointer;" onclick="togglePassword()">
                                                <i class="bi bi-eye" id="toggleIcon"></i>
                                            </span>
                                        </div>

                                        <!-- Terms -->
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" name="terms" required>
                                            <label class="form-check-label small">
                                                I agree to the Terms & Conditions
                                            </label>
                                        </div>

                                        <!-- Link -->
                                        <div class="text-center mb-3">
                                            <a href="/QuickEx/includes/User/userlog.php"
                                                class="small text-decoration-none">
                                                Already have an account? Login
                                            </a>
                                        </div>

                                        <!-- Submit -->
                                        <button type="submit" class="btn btn-primary w-100 fw-semibold"
                                            name="btnregister">
                                            <i class="bi bi-person-check me-2"></i>Create Account
                                        </button>

                                    </form>

                                </div>

                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </section>
        <!-- SignUp Section -->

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
                icon.classList.replace("bi-eye", "bi-eye-slash");
            } else {
                password.type = "password";
                icon.classList.replace("bi-eye-slash", "bi-eye");
            }
        }
    </script>

</body>

</html>