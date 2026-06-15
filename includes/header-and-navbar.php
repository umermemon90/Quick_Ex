<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

        <a href="/QuickEx/index.php" class="logo d-flex align-items-center me-auto">
            <img src="/QuickEx/assets/img/QuickEx-logo.png" class="img-fluid" style="max-height: 100px;">
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="/QuickEx/index.php" class="active">Home</a></li>
                <li><a href="/QuickEx/about.php">About</a></li>
                <li><a href="/QuickEx/services.php">Services</a></li>
               
                <li><a href="/QuickEx/contact.php">Contact</a></li>
                <li><a href="/QuickEx/get-a-quote.php">Get a Quote</a></li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true): ?>
            
            <a class="btn-getstarted" href="/QuickEx/includes/User/logout.php">Logout</a>
        <?php else: ?>
            <a class="btn-getstarted me-2" href="/QuickEx/login.php">Login</a>
            <a class="btn-getstarted" href="/QuickEx/register.php">Sign up</a>
        <?php endif; ?>

    </div>
</header>