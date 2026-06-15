<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Services - QuickEx Courier Services</title>
  <meta name="description" content="Explore our comprehensive courier and delivery services including express delivery, logistics, packaging, and warehousing">
  <meta name="keywords" content="courier services, delivery, logistics, packaging, warehousing, cargo">

  <!-- Favicons -->
  <link href="assets/img/favicon-logo.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- Custom CSS for service cards -->
  <style>
    .service-card {
      background: white;
      border-radius: 10px;
      padding: 30px 20px;
      text-align: center;
      box-shadow: 0 5px 30px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
      height: 100%;
      position: relative;
      overflow: hidden;
    }
    
    .service-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 40px rgba(13, 110, 253, 0.15);
    }
    
    .service-icon {
      width: 80px;
      height: 80px;
      margin: 0 auto 25px;
      background: linear-gradient(135deg, #0d6efd, #0b5ed7);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 2.5rem;
      box-shadow: 0 10px 20px rgba(13, 110, 253, 0.3);
      transition: all 0.3s ease;
    }
    
    .service-card:hover .service-icon {
      transform: scale(1.1) rotate(5deg);
    }
    
    .service-card h3 {
      font-size: 1.5rem;
      font-weight: 600;
      margin-bottom: 15px;
      color: #333;
    }
    
    .service-card p {
      color: #666;
      margin-bottom: 20px;
      line-height: 1.6;
    }
    
    .service-link {
      color: #0d6efd;
      text-decoration: none;
      font-weight: 500;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      transition: all 0.3s ease;
    }
    
    .service-link:hover {
      color: #0b5ed7;
      gap: 10px;
    }
    
    .feature-item {
      background: white;
      border-radius: 10px;
      padding: 40px;
      box-shadow: 0 5px 30px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
    }
    
    .feature-item:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }
    
    .feature-icon {
      width: 60px;
      height: 60px;
      background: #e6f0ff;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #0d6efd;
      font-size: 1.8rem;
      margin-bottom: 20px;
    }
  </style>

</head>

<body class="services-page">

  <?php include("./includes/header-and-navbar.php")?>

  <main class="main">

    <!-- Page Title -->
    <div class="page-title dark-background" data-aos="fade" style="background-image: url(assets/img/page-title-bg.jpg);">
      <div class="container position-relative">
        <h1>Our Services</h1>
        <p>Comprehensive courier and logistics solutions tailored to meet your personal and business shipping needs.</p>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Services</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Featured Services Section -->
    <section id="featured-services" class="featured-services section">

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="100">
            <div class="icon flex-shrink-0"><i class="fa-solid fa-cart-flatbed"></i></div>
            <div>
              <h4 class="title">Express Delivery</h4>
              <p class="description">Fast and reliable express delivery service for urgent shipments. Same-day and next-day delivery options available in major cities.</p>
              <a href="#" class="readmore stretched-link"><span>Learn More</span><i class="bi bi-arrow-right"></i></a>
            </div>
          </div>
          <!-- End Service Item -->

          <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="200">
            <div class="icon flex-shrink-0"><i class="fa-solid fa-truck"></i></div>
            <div>
              <h4 class="title">Logistics Solutions</h4>
              <p class="description">End-to-end logistics management including supply chain coordination, fleet management, and route optimization for businesses.</p>
              <a href="#" class="readmore stretched-link"><span>Learn More</span><i class="bi bi-arrow-right"></i></a>
            </div>
          </div><!-- End Service Item -->

          <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="300">
            <div class="icon flex-shrink-0"><i class="fa-solid fa-truck-ramp-box"></i></div>
            <div>
              <h4 class="title">Cargo Services</h4>
              <p class="description">Domestic and international cargo shipping with competitive rates. Special handling for heavy and oversized items.</p>
              <a href="#" class="readmore stretched-link"><span>Learn More</span><i class="bi bi-arrow-right"></i></a>
            </div>
          </div><!-- End Service Item -->

        </div>

      </div>

    </section><!-- /Featured Services Section -->

    <!-- Main Services Section -->
    <section id="services" class="services section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span>What We Offer<br></span>
        <h2>Our Complete Services</h2>
        <p>From document delivery to freight shipping, we've got you covered with our comprehensive range of services</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="service-card">
              <div class="service-icon">
                <i class="fa-solid fa-warehouse"></i>
              </div>
              <h3>Secure Storage</h3>
              <p>Climate-controlled storage facilities with 24/7 security monitoring. Perfect for business inventory or personal belongings. Flexible rental terms available.</p>
              <a href="#" class="service-link">Learn More <i class="bi bi-arrow-right"></i></a>
            </div>
          </div><!-- End Service Card -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="service-card">
              <div class="service-icon">
                <i class="fa-solid fa-chart-line"></i>
              </div>
              <h3>Logistics Management</h3>
              <p>Complete supply chain solutions including inventory management, order fulfillment, and last-mile delivery optimization for e-commerce businesses.</p>
              <a href="#" class="service-link">Learn More <i class="bi bi-arrow-right"></i></a>
            </div>
          </div><!-- End Service Card -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-card">
              <div class="service-icon">
                <i class="fa-solid fa-ship"></i>
              </div>
              <h3>Cargo Shipping</h3>
              <p>Air, sea, and land cargo options for domestic and international shipments. Competitive rates, customs clearance assistance, and real-time tracking.</p>
              <a href="#" class="service-link">Learn More <i class="bi bi-arrow-right"></i></a>
            </div>
          </div><!-- End Service Card -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="service-card">
              <div class="service-icon">
                <i class="fa-solid fa-truck-fast"></i>
              </div>
              <h3>Trucking & Freight</h3>
              <p>Full truckload (FTL) and less-than-truckload (LTL) services. GPS-tracked vehicles, professional drivers, and timely deliveries across the country.</p>
              <a href="#" class="service-link">Learn More <i class="bi bi-arrow-right"></i></a>
            </div>
          </div><!-- End Service Card -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
            <div class="service-card">
              <div class="service-icon">
                <i class="fa-solid fa-box-open"></i>
              </div>
              <h3>Professional Packaging</h3>
              <p>Custom packaging solutions for fragile, valuable, or oddly-shaped items. High-quality materials and expert packing to ensure safe transit.</p>
              <a href="#" class="service-link">Learn More <i class="bi bi-arrow-right"></i></a>
            </div>
          </div><!-- End Service Card -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
            <div class="service-card">
              <div class="service-icon">
                <i class="fa-solid fa-building"></i>
              </div>
              <h3>Warehousing</h3>
              <p>Modern warehousing facilities with inventory management, order picking, packing, and distribution services. Scalable solutions for growing businesses.</p>
              <a href="#" class="service-link">Learn More <i class="bi bi-arrow-right"></i></a>
            </div>
          </div><!-- End Service Card -->

        </div>

      </div>

    </section><!-- /Main Services Section -->

    <!-- Why Choose Us Section -->
    <section id="features" class="features section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span>Why Choose Us</span>
        <h2>Why QuickEx Stands Out</h2>
        <p>Discover what makes us the preferred choice for thousands of customers</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row g-4">

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <div class="feature-item d-flex">
              <div class="feature-icon flex-shrink-0">
                <i class="bi bi-clock-history"></i>
              </div>
              <div class="ms-4">
                <h3>Lightning Fast Delivery</h3>
                <p class="mb-0">Our optimized routes and dedicated fleet ensure your packages reach their destination in record time. Same-day delivery available in select cities.</p>
              </div>
            </div>
          </div><!-- End Feature Item -->

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
            <div class="feature-item d-flex">
              <div class="feature-icon flex-shrink-0">
                <i class="bi bi-shield-check"></i>
              </div>
              <div class="ms-4">
                <h3>Secure & Reliable</h3>
                <p class="mb-0">Every package is handled with care. Insurance options available for valuable items. GPS tracking and delivery confirmation for peace of mind.</p>
              </div>
            </div>
          </div><!-- End Feature Item -->

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
            <div class="feature-item d-flex">
              <div class="feature-icon flex-shrink-0">
                <i class="bi bi-geo-alt"></i>
              </div>
              <div class="ms-4">
                <h3>Pan-India Coverage</h3>
                <p class="mb-0">We deliver to over 500 cities across India, including remote locations. Our extensive network ensures no address is too far.</p>
              </div>
            </div>
          </div><!-- End Feature Item -->

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
            <div class="feature-item d-flex">
              <div class="feature-icon flex-shrink-0">
                <i class="bi bi-phone"></i>
              </div>
              <div class="ms-4">
                <h3>Real-Time Tracking</h3>
                <p class="mb-0">Track your package 24/7 through our website or mobile app. Get SMS and email updates at every stage of the journey.</p>
              </div>
            </div>
          </div><!-- End Feature Item -->

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="500">
            <div class="feature-item d-flex">
              <div class="feature-icon flex-shrink-0">
                <i class="bi bi-headset"></i>
              </div>
              <div class="ms-4">
                <h3>24/7 Customer Support</h3>
                <p class="mb-0">Our dedicated support team is always available via phone, email, or live chat to assist you with any questions or concerns.</p>
              </div>
            </div>
          </div><!-- End Feature Item -->

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="600">
            <div class="feature-item d-flex">
              <div class="feature-icon flex-shrink-0">
                <i class="bi bi-cash-stack"></i>
              </div>
              <div class="ms-4">
                <h3>Competitive Pricing</h3>
                <p class="mb-0">Affordable rates with no hidden charges. Volume discounts available for business customers. Get instant quotes online.</p>
              </div>
            </div>
          </div><!-- End Feature Item -->

        </div>

      </div>

    </section><!-- /Why Choose Us Section -->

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
                <h3>Rajesh Mehta</h3>
                <h4>Business Owner</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>QuickEx handles all our business shipments. Their logistics management is seamless and the tracking system is incredibly accurate. Highly recommended!</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/testimonials/testimonials-2.jpg" class="testimonial-img" alt="">
                <h3>Priya Sharma</h3>
                <h4>E-commerce Seller</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>The warehousing and fulfillment services have been a game-changer for my online store. QuickEx handles my inventory and shipping perfectly.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="assets/img/testimonials/testimonials-3.jpg" class="testimonial-img" alt="">
                <h3>Amit Kumar</h3>
                <h4>Frequent Shipper</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>I use QuickEx for all my personal and business shipping needs. Their express delivery is truly fast and the packaging service is excellent.</span>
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
        <span>Frequently Asked Questions</span>
        <h2>Frequently Asked Questions</h2>
        <p>Find answers to common questions about our services</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row justify-content-center">

          <div class="col-lg-10">

            <div class="faq-container">

              <div class="faq-item faq-active" data-aos="fade-up" data-aos-delay="200">
                <i class="faq-icon bi bi-question-circle"></i>
                <h3>How can I track my courier?</h3>
                <div class="faq-content">
                  <p>Enter your tracking number in the "Track Your Courier" section on the home page to get real-time updates on your package location and delivery status.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item" data-aos="fade-up" data-aos-delay="300">
                <i class="faq-icon bi bi-question-circle"></i>
                <h3>How do I create an account?</h3>
                <div class="faq-content">
                  <p>Click on "Sign Up" in the top right corner, fill in your details including name, email, and phone number, then submit the form to register. You'll receive a confirmation email to verify your account.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item" data-aos="fade-up" data-aos-delay="400">
                <i class="faq-icon bi bi-question-circle"></i>
                <h3>What is the delivery time?</h3>
                <div class="faq-content">
                  <p>Delivery time depends on your location and selected service. Same-day delivery is available within city limits, next-day for nearby cities, and 2-3 days for interstate deliveries. You can check estimated delivery time during booking.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
                <i class="faq-icon bi bi-question-circle"></i>
                <h3>How can I get a quote?</h3>
                <div class="faq-content">
                  <p>Use our "Get a Quote" tool on the website by entering pickup location, delivery location, package weight, and dimensions. You'll see estimated charges instantly before booking.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <div class="faq-item" data-aos="fade-up" data-aos-delay="600">
                <i class="faq-icon bi bi-question-circle"></i>
                <h3>How can I contact customer support?</h3>
                <div class="faq-content">
                  <p>You can reach us 24/7 via phone at +91 12345 67890, email at support@quickex.com, or through our live chat feature available on the website and mobile app.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

            </div>

          </div>

        </div>

      </div>

    </section><!-- /Faq Section -->

  </main>

  <?php include("./includes/footer.php")?>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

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