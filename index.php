<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>QuickEx - Courier Services</title>
  <meta name="description" content="Fast and reliable courier delivery services">
  <meta name="keywords" content="courier, delivery, logistics, shipping, tracking">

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

<body class="index-page">

  <?php include("./includes/header-and-navbar.php") ?>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">

      <img src="assets/img/world-dotted-map.png" alt="" class="hero-bg" data-aos="fade-in">

      <div class="container mt-3">
        <div class="row gy-4 d-flex justify-content-between">
          <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">
            <h2 data-aos="fade-up">Your Lightning Fast Delivery Partner</h2>

            <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true): ?>
              <h3 data-aos="fade-up" data-aos-delay="100">
                Welcome back, <?= htmlspecialchars($_SESSION['user_name']); ?>!
              </h3>
              <p data-aos="fade-up" data-aos-delay="150">
                We're thrilled to see you again. Track your packages, check your deliveries, and enjoy lightning-fast
                service with QuickEx.
              </p>
            <?php else: ?>
              <p data-aos="fade-up" data-aos-delay="100">
                Experience the fastest courier service with real-time tracking, secure packaging, and reliable delivery. 
                We ensure your packages reach their destination safely and on time, every time. Join thousands of satisfied 
                customers who trust QuickEx for all their shipping needs.
              </p>
            <?php endif; ?>

            <form action="#" class="form-search d-flex align-items-stretch mb-3" data-aos="fade-up"
              data-aos-delay="200">
              <input type="text" class="form-control" placeholder="Enter your Tracking Number...">
              <button type="submit" class="btn btn-primary">Track Courier</button>
            </form>

          </div>

          <div class="col-lg-5 order-1 order-lg-2 hero-img" data-aos="zoom-out">
            <img src="assets/img/hero-img.svg" class="img-fluid mb-3 mb-lg-0" alt="">
          </div>

        </div>

      </div>

    </section>
    <!-- /Hero Section -->

    <!-- Login Options Section -->
    <section id="featured-services" class="featured-services section">

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="100">
            <div class="icon flex-shrink-0"><i class="fa-solid fa-user-gear"></i></div>
            <div>
              <h4 class="title">Admin Login</h4>
              <p class="description">
                Access the admin dashboard to manage courier operations, update shipment statuses, monitor deliveries,
                and control user activities. Enter your admin credentials to securely manage the entire system.
              </p>
              <a href="./includes/Admin/adminlog.php" class="readmore stretched-link"><span>Login as Admin</span><i
                  class="bi bi-arrow-right"></i></a>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="200">
            <div class="icon flex-shrink-0"><i class="fa-solid fa-user-tie"></i></div>
            <div>
              <h4 class="title">Agent Login</h4>
              <p class="description">
                Access the agent dashboard to manage your courier assignments, update shipment statuses, and communicate 
                with users. Enter your agent credentials to securely access your account and handle deliveries.
              </p>
              <a href="./includes/Agent/agentlog.php" class="readmore stretched-link"><span>Login as Agent</span><i
                  class="bi bi-arrow-right"></i></a>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="300">
            <div class="icon flex-shrink-0"><i class="fa-solid fa-user"></i></div>
            <div>
              <h4 class="title">User Login</h4>
              <p class="description">
                Access your personal dashboard to track shipments, view delivery updates, manage your profile, and 
                schedule new pickups. Enter your credentials to securely access your account and monitor all your packages.
              </p>
              <a href="./includes/User/userlog.php" class="readmore stretched-link"><span>Login as User</span><i
                  class="bi bi-arrow-right"></i></a>
            </div>
          </div>

        </div>

      </div>

    </section>
    <!-- Login Options Section Ends -->

    <!-- About Section -->
    <section id="about" class="about section">

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-6 position-relative align-self-start order-lg-last order-first" data-aos="fade-up"
            data-aos-delay="200">
            <img src="assets/img/about.jpg" class="img-fluid" alt="About QuickEx">
            <a href="https://www.youtube.com/watch?v=Y7f98aduVJ8" class="glightbox pulsating-play-btn"></a>
          </div>

          <div class="col-lg-6 content order-last  order-lg-first" data-aos="fade-up" data-aos-delay="100">
            <h3>About QuickEx</h3>
            <p>
              QuickEx is a leading courier service provider dedicated to delivering your packages with speed, security, 
              and reliability. Founded in 2015, we have grown to serve thousands of customers across the country with 
              our innovative tracking system and dedicated delivery network.
            </p>
            <ul>
              <li>
                <i class="bi bi-diagram-3"></i>
                <div>
                  <h5>Extensive Delivery Network</h5>
                  <p>Connect with our vast network of delivery partners covering all major cities and remote locations</p>
                </div>
              </li>
              <li>
                <i class="bi bi-fullscreen-exit"></i>
                <div>
                  <h5>Real-Time Package Tracking</h5>
                  <p>Monitor your shipment's journey from pickup to delivery with our advanced GPS tracking system</p>
                </div>
              </li>
              <li>
                <i class="bi bi-broadcast"></i>
                <div>
                  <h5>24/7 Customer Support</h5>
                  <p>Our dedicated support team is always available to assist you with any questions or concerns</p>
                </div>
              </li>
            </ul>
          </div>

        </div>

      </div>

    </section><!-- /About Section -->

    <!-- Services Section -->
    <section id="services" class="services section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span>Our Services<br></span>
        <h2>Our Services</h2>
        <p>Comprehensive courier and logistics solutions tailored to your needs</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="card">
              <div class="card-img">
                <img src="assets/img/service-1.jpg" alt="Storage" class="img-fluid">
              </div>
              <h3>Secure Storage</h3>
              <p>Safe and temperature-controlled storage facilities for your valuable items with 24/7 security monitoring</p>
            </div>
          </div><!-- End Card Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="card">
              <div class="card-img">
                <img src="assets/img/service-2.jpg" alt="Logistics" class="img-fluid">
              </div>
              <h3><a href="#" class="stretched-link">Logistics Management</a></h3>
              <p>End-to-end logistics solutions including route optimization, fleet management, and supply chain coordination</p>
            </div>
          </div><!-- End Card Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="card">
              <div class="card-img">
                <img src="assets/img/service-3.jpg" alt="Cargo" class="img-fluid">
              </div>
              <h3><a href="#" class="stretched-link">Cargo Services</a></h3>
              <p>Domestic and international cargo shipping with competitive rates and reliable delivery timelines</p>
            </div>
          </div><!-- End Card Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="card">
              <div class="card-img">
                <img src="assets/img/service-4.jpg" alt="Trucking" class="img-fluid">
              </div>
              <h3><a href="#" class="stretched-link">Trucking & Freight</a></h3>
              <p>Full truckload and less-than-truckload shipping options with real-time vehicle tracking</p>
            </div>
          </div><!-- End Card Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
            <div class="card">
              <div class="card-img">
                <img src="assets/img/service-5.jpg" alt="Packaging" class="img-fluid">
              </div>
              <h3>Professional Packaging</h3>
              <p>Custom packaging solutions to ensure your items are protected during transit, including fragile item handling</p>
            </div>
          </div><!-- End Card Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
            <div class="card">
              <div class="card-img">
                <img src="assets/img/service-6.jpg" alt="Warehousing" class="img-fluid">
              </div>
              <h3><a href="#" class="stretched-link">Warehousing</a></h3>
              <p>Modern warehousing facilities with inventory management, order fulfillment, and distribution services</p>
            </div>
          </div><!-- End Card Item -->

        </div>

      </div>

    </section><!-- /Services Section -->

    <!-- Call To Action Section -->
    <section id="call-to-action" class="call-to-action section dark-background">

      <img src="assets/img/cta-bg.jpg" alt="Call to Action Background">

      <div class="container">
        <div class="row justify-content-center" data-aos="zoom-in" data-aos-delay="100">
          <div class="col-xl-10">
            <div class="text-center">
              <h3>Ready to Ship With Us?</h3>
              <p>Join thousands of satisfied customers who trust QuickEx for their courier needs. Get started today with our easy-to-use platform and experience the fastest delivery service in town. Sign up now and enjoy exclusive benefits for new members!</p>
              <a class="cta-btn" href="./includes/User/userlog.php">Get Started Now</a>
            </div>
          </div>
        </div>
      </div>

    </section><!-- /Call To Action Section -->

    <!-- Features Section -->
    <section id="features" class="features section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span>Why Choose Us</span>
        <h2>Why Choose QuickEx</h2>
        <p>Discover the features that make us the preferred courier service provider</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4 align-items-center features-item">
          <div class="col-md-5 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="100">
            <img src="assets/img/features-1.jpg" class="img-fluid" alt="Fast Delivery">
          </div>
          <div class="col-md-7" data-aos="fade-up" data-aos-delay="100">
            <h3>Lightning Fast Deliveries with Real-Time Updates</h3>
            <p class="fst-italic">
              Our optimized routes and dedicated delivery fleet ensure your packages reach their destination faster than ever before.
            </p>
            <ul>
              <li><i class="bi bi-check"></i><span> Same-day and next-day delivery options available in major cities</span></li>
              <li><i class="bi bi-check"></i> <span>Real-time SMS and email notifications at every step</span></li>
              <li><i class="bi bi-check"></i> <span>Guaranteed delivery time slots with money-back guarantee</span></li>
            </ul>
          </div>
        </div><!-- Features Item -->

        <div class="row gy-4 align-items-center features-item">
          <div class="col-md-5 order-1 order-md-2 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="200">
            <img src="assets/img/features-2.jpg" class="img-fluid" alt="Secure Handling">
          </div>
          <div class="col-md-7 order-2 order-md-1" data-aos="fade-up" data-aos-delay="200">
            <h3>Secure Handling and Insurance Coverage</h3>
            <p class="fst-italic">
              Your packages are in safe hands with our trained professionals and comprehensive insurance options.
            </p>
            <p>
              Every package is handled with care and precision. We offer insurance coverage for valuable items, 
              special handling for fragile goods, and secure packaging materials. Our team undergoes regular training 
              to ensure the highest standards of package handling and customer service.
            </p>
          </div>
        </div><!-- Features Item -->

        <div class="row gy-4 align-items-center features-item">
          <div class="col-md-5 d-flex align-items-center" data-aos="zoom-out">
            <img src="assets/img/features-3.jpg" class="img-fluid" alt="Advanced Tracking">
          </div>
          <div class="col-md-7" data-aos="fade-up">
            <h3>Advanced Tracking Technology</h3>
            <p>Stay informed about your package's journey with our state-of-the-art tracking system.</p>
            <ul>
              <li><i class="bi bi-check"></i> <span>GPS-enabled real-time tracking on interactive maps</span></li>
              <li><i class="bi bi-check"></i><span> Delivery confirmation with digital signatures and photos</span></li>
              <li><i class="bi bi-check"></i> <span>Mobile app for tracking on the go</span></li>
            </ul>
          </div>
        </div><!-- Features Item -->

        <div class="row gy-4 align-items-center features-item">
          <div class="col-md-5 order-1 order-md-2 d-flex align-items-center" data-aos="zoom-out">
            <img src="assets/img/features-4.jpg" class="img-fluid" alt="Customer Support">
          </div>
          <div class="col-md-7 order-2 order-md-1" data-aos="fade-up">
            <h3>24/7 Customer Support Team</h3>
            <p class="fst-italic">
              We're always here to help you with any questions or concerns about your shipments.
            </p>
            <p>
              Our customer support team is available round the clock via phone, email, and live chat. Whether you need 
              help tracking a package, scheduling a pickup, or have a complaint, we're just a call away. We pride ourselves 
              on quick response times and effective problem resolution.
            </p>
          </div>
        </div><!-- Features Item -->

      </div>

    </section><!-- /Features Section -->

    <!-- Pricing Section -->
    <section id="pricing" class="pricing section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span>Delivery Charges</span>
        <h2>Shipping Rates by Location</h2>
        <p>Affordable rates based on your delivery location</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="100">
            <div class="pricing-item">
              <h3>Local Delivery</h3>
              <h4><sup>₹</sup>50<span> - ₹100</span></h4>
              <p class="text-muted mb-3">Within same city</p>
              <ul>
                <li><i class="bi bi-check"></i> <span>Same-day delivery available</span></li>
                <li><i class="bi bi-check"></i> <span>Real-time tracking included</span></li>
                <li><i class="bi bi-check"></i> <span>Package weight up to 5kg</span></li>
                <li><i class="bi bi-check"></i> <span>Free pickup from your location</span></li>
                <li class="na"><i class="bi bi-x"></i> <span>Insurance not included</span></li>
              </ul>
              <a href="#" class="buy-btn">Get Quote</a>
            </div>
          </div><!-- End Pricing Item -->

          <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="200">
            <div class="pricing-item featured">
              <h3>Within State</h3>
              <h4><sup>₹</sup>150<span> - ₹300</span></h4>
              <p class="text-muted mb-3">Same state delivery</p>
              <ul>
                <li><i class="bi bi-check"></i> <span>Delivery in 1-2 business days</span></li>
                <li><i class="bi bi-check"></i> <span>Real-time tracking included</span></li>
                <li><i class="bi bi-check"></i> <span>Package weight up to 10kg</span></li>
                <li><i class="bi bi-check"></i> <span>Free pickup from your location</span></li>
                <li><i class="bi bi-check"></i> <span>Insurance up to ₹5000 included</span></li>
              </ul>
              <a href="#" class="buy-btn">Get Quote</a>
            </div>
          </div><!-- End Pricing Item -->

          <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="300">
            <div class="pricing-item">
              <h3>Interstate</h3>
              <h4><sup>₹</sup>350<span> - ₹800</span></h4>
              <p class="text-muted mb-3">Other states</p>
              <ul>
                <li><i class="bi bi-check"></i> <span>Delivery in 3-5 business days</span></li>
                <li><i class="bi bi-check"></i> <span>Real-time tracking included</span></li>
                <li><i class="bi bi-check"></i> <span>Package weight up to 20kg</span></li>
                <li><i class="bi bi-check"></i> <span>Free pickup from your location</span></li>
                <li><i class="bi bi-check"></i> <span>Insurance up to ₹10,000 included</span></li>
              </ul>
              <a href="#" class="buy-btn">Get Quote</a>
            </div>
          </div><!-- End Pricing Item -->

        </div>
        
        <div class="row mt-4">
          <div class="col-12 text-center">
            <p class="text-muted"><small>* Additional charges may apply for heavy packages (above weight limit) or special handling requirements. Contact our support team for exact quotes.</small></p>
          </div>
        </div>

      </div>

    </section><!-- /Pricing Section -->

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section dark-background">

      <img src="assets/img/testimonials-bg.jpg" class="testimonials-bg" alt="">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              }
            }
          </script>
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/testimonials/testimonials-1.jpg" class="testimonial-img" alt="">
                <h3>Saul Goodman</h3>
                <h4>Small Business Owner</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                    class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>QuickEx has transformed how I ship products to my customers. Their tracking system is incredibly accurate and deliveries always arrive on time. Highly recommended!</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/testimonials/testimonials-2.jpg" class="testimonial-img" alt="">
                <h3>Sara Wilsson</h3>
                <h4>E-commerce Store Manager</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                    class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>We've been using QuickEx for over two years now. Their reliable service and competitive pricing have helped our business grow. The customer support team is exceptional!</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/testimonials/testimonials-3.jpg" class="testimonial-img" alt="">
                <h3>Jena Karlis</h3>
                <h4>Online Retailer</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                    class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>The real-time tracking feature is a game-changer. My customers love being able to see exactly where their packages are. QuickEx is now our exclusive shipping partner.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/testimonials/testimonials-4.jpg" class="testimonial-img" alt="">
                <h3>Matt Brandon</h3>
                <h4>Freelance Photographer</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                    class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>As a photographer, I need to ship expensive equipment safely. QuickEx handles my gear with care and the insurance gives me peace of mind. Great service!</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/testimonials/testimonials-5.jpg" class="testimonial-img" alt="">
                <h3>John Larson</h3>
                <h4>Startup Founder</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                    class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>The API integration was seamless for our platform. Now we can offer shipping solutions directly to our customers. QuickEx has been an invaluable partner for our growth.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>

    </section><!-- /Testimonials Section -->

    <!-- Faq Section -->
    <section id="faq" class="faq section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span>FREQUENTLY ASKED QUESTIONS</span>
        <h2>FREQUENTLY ASKED QUESTIONS (FAQs)</h2>
        <p>Find answers to common questions about our courier services</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row justify-content-center">

          <div class="col-lg-10">

            <div class="faq-container">

              <div class="faq-item faq-active" data-aos="fade-up" data-aos-delay="200">
                <i class="faq-icon bi bi-question-circle"></i>
                <h3>1. How can I track my courier?</h3>
                <div class="faq-content">
                  <p>Enter your tracking number in the "Track Your Courier" section on the home page to get real-time updates.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item" data-aos="fade-up" data-aos-delay="300">
                <i class="faq-icon bi bi-question-circle"></i>
                <h3>2. How do I create an account?</h3>
                <div class="faq-content">
                  <p>Click Sign Up, fill in your details, and submit the form to register.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item" data-aos="fade-up" data-aos-delay="400">
                <i class="faq-icon bi bi-question-circle"></i>
                <h3>3. What is the delivery time?</h3>
                <div class="faq-content">
                  <p>Delivery time depends on your location and selected service (standard, express, or same-day).</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
                <i class="faq-icon bi bi-question-circle"></i>
                <h3>4. How can I get a quote?</h3>
                <div class="faq-content">
                  <p>Use the Get a Quote tool on our website to see estimated charges.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item" data-aos="fade-up" data-aos-delay="600">
                <i class="faq-icon bi bi-question-circle"></i>
                <h3>5. How can I contact customer support?</h3>
                <div class="faq-content">
                  <p>You can reach us 24/7 via phone, email, or live chat.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

            </div>

          </div>

        </div>

      </div>

    </section><!-- /Faq Section -->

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

</body>

</html>