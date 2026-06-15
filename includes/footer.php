<footer id="footer" class="footer dark-background">

    <div class="container footer-top">
        <div class="row gy-4">
            <div class="col-lg-4 col-md-6 footer-about">
                <a href="/QuickEx/index.php" class="logo d-flex align-items-center">
                    <span class="sitename"><span style="color: #ff751f;">Quick</span><span style="color: #5170ff;">Ex</span></span>
                </a>
                <p class="mt-3">Your trusted courier partner for fast and reliable deliveries across Pakistan. Real-time tracking and 24/7 customer support.</p>
                <div class="social-links d-flex mt-3">
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-linkedin"></i></a>
                    <a href="#"><i class="bi bi-youtube"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6 footer-links">
                <h4>Useful Links</h4>
                <ul>
                    <li><a href="/QuickEx/index.php">Home</a></li>
                    <li><a href="/QuickEx/about.php">About us</a></li>
                    <li><a href="/QuickEx/services.php">Services</a></li>
                    <li><a href="/QuickEx/service-details.php">Terms of service</a></li>
                    <li><a href="/QuickEx/starter-page.php">Privacy policy</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6 footer-contact">
                <h4>Contact Us</h4>
                <p><i class="bi bi-geo-alt-fill me-2"></i> 123, Business Hub, Shahrah-e-Faisal</p>
                <p><i class="bi bi-building me-2"></i> Karachi - 74400, Sindh</p>
                <p><i class="bi bi-flag-fill me-2"></i> Pakistan 🇵🇰</p>
                <p class="mt-3"><i class="bi bi-telephone-fill me-2"></i> <strong>Phone:</strong> +92 21 1234567</p>
                <p><i class="bi bi-envelope-fill me-2"></i> <strong>Email:</strong> info@quickex.pk</p>
            </div>

            <div class="col-lg-3 col-md-6 footer-links text-center">
                <img src="/QuickEx/assets/img/footer-logo.png" class="img-fluid" style="max-width: 150px;" alt="QuickEx Logo">
            </div>

        </div>
    </div>

    <div class="container copyright text-center mt-4">
        <p>© <span>Copyright</span> <strong class="px-1 sitename">QuickEx</strong> <span> - All Rights Reserved</span></p>
    </div>

</footer>

<style>
.footer {
    background: #0a1e3c;
    color: #fff;
    padding: 40px 0 20px;
    font-size: 14px;
}

.footer .logo span {
    font-size: 28px;
    font-weight: 700;
}

.footer p {
    color: #ccc;
    line-height: 1.6;
    margin-bottom: 10px;
}

.footer .social-links a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    background: rgba(255, 255, 255, 0.1);
    color: #fff;
    border-radius: 50%;
    margin-right: 8px;
    text-decoration: none;
    transition: all 0.3s;
}

.footer .social-links a:hover {
    background: #0d6efd;
    transform: translateY(-3px);
}

.footer h4 {
    font-size: 16px;
    font-weight: 600;
    color: #fff;
    margin-bottom: 20px;
    position: relative;
    padding-bottom: 10px;
}

.footer h4::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 40px;
    height: 2px;
    background: #0d6efd;
}

.footer ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer ul li {
    margin-bottom: 10px;
}

.footer ul a {
    color: #ccc;
    text-decoration: none;
    transition: all 0.3s;
    display: inline-block;
}

.footer ul a:hover {
    color: #0d6efd;
    transform: translateX(5px);
}

.footer-contact p {
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.footer-contact i {
    color: #0d6efd;
    font-size: 16px;
    width: 20px;
}

.footer .copyright {
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    padding-top: 20px;
    color: #ccc;
}

.footer .copyright strong {
    color: #fff;
}

/* Responsive Fixes - Sab center ho ga */
@media (max-width: 991px) {
    .footer .footer-about {
        text-align: center;
    }
    .footer .social-links {
        justify-content: center;
    }
    .footer .footer-links {
        text-align: center;
    }
    .footer .footer-links ul {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .footer .footer-links ul li {
        text-align: center;
        width: 100%;
    }
    .footer .footer-links ul a {
        display: inline-block;
        text-align: center;
    }
    .footer .footer-contact {
        text-align: center !important;
    }
    .footer .footer-contact p {
        justify-content: center;
    }
    .footer h4::after {
        left: 50%;
        transform: translateX(-50%);
    }
}

@media (max-width: 767px) {
    .footer {
        padding: 30px 0 15px;
    }
    .footer .col-6 {
        margin-bottom: 25px;
    }
    .footer .footer-links img {
        margin-top: 15px;
    }
    .footer ul li {
        text-align: center;
    }
}
</style>