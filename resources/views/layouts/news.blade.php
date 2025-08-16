<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <!-- boostrap -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" />
     <!-- FontAwesome CDN -->
     <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
     <!-- Bootstrap 5 -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <!-- Animate.css -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
     <!-- FontAwesome (optional for icons) -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
     <!-- aos -->
     <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
     <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
     <!-- Animate On Scroll (AOS) -->
     <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
     <!-- Owl Carousel -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"/>
    <title>Webstack-Ict-Global</title>
      <link rel="icon" href="{{ asset('assets/img/mainlogowebstack (2).PNG') }}">
     <link rel="stylesheet" href="{{ asset('assets/webstack-css/news.css') }}">
</head>

<body>
    <!-- Facebook WIG -->
<div id="fb-root"></div>
<script async defer crossorigin="anonymous"
  src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v18.0" nonce="xWfY123A">
</script>



   <!-- navbar -->
 <nav class="navbar navbar-expand-lg navbar-dark py-3">
    <div class="container d-flex justify-content-between align-items-center">
      <!-- Logo + Brand -->
      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="{{ asset('assets/img/mainlogowebstack (2).PNG') }}" alt="Logo" style="width: 40px; height: auto; margin-right: 10px;">
        <span class="fw-bold fs-5">Webstack-Ict-Global</span>
      </a>
  
      <!-- Toggler -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
  
      <!-- Nav & Buttons -->
      <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
        <ul class="navbar-nav mx-auto text-center">
         <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('user.about') }}">About Us</a></li> <!-- Added About Us -->
            <li class="nav-item"><a class="nav-link" href="{{ route('user.contact') }}">Contact Me</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Programs</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('user.digital-skills') }}">Digital-Skills-Training</a></li>
              <li><a class="dropdown-item" href="{{ route('user.web-development') }}">Web-Development</a></li>
              <li><a class="dropdown-item" href="{{ route('user.co-working-space') }}">Co-Working Space</a></li>
            </ul>
          </li>
        </ul>
  
        <!-- Login/Register Dropdown -->
        <ul class="navbar-nav">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
              <i class="fas fa-user"></i> Join-us
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="{{ route('login') }}"><i class="fas fa-sign-in-alt"></i> Login</a></li>
              <li><a class="dropdown-item" href="{{ route('register') }}"><i class="fas fa-user-plus"></i> Signup</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
 </nav>
<!-- Navbar Ends --> 


@yield('content')

<!-- Footer Start -->
  <div class="container-fluid footer-bg text-white pt-5">
    <div class="container py-5">
        <div class="row gy-5">
            <!-- Newsletter -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="footer-card p-4 text-center h-100 rounded shadow">
                    <h4 class="mb-3"><i class="bi bi-envelope-paper me-2"></i>Join Our Newsletter</h4>
                    <p>Be among the first to receive our updates and opportunities directly in your inbox.</p>
                    <form action="https://innovation.anambrastate.gov.ng/frontend/newsletter_subscribe" method="post">
                        <input type="text" name="name" class="form-control mb-3" placeholder="Your Name" required>
                        <div class="input-group">
                            <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                            <button type="submit" class="btn btn-primary">Sign Up</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-2 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <h5 class="text-white mb-4">Get In Touch</h5>
                <p><i class="bi bi-geo-alt me-2"></i>High-Tenstion Road Aroma Awka,Anambra State.  </p>
                <p><i class="bi bi-envelope-open me-2"></i>WebstackIctGlobal.com</p>
                <p><i class="bi bi-telephone me-2"></i>08105098919</p>
                <div class="d-flex mt-3">
                    <a class="btn btn-light btn-sm rounded-circle me-2" href="https://www.facebook.com/profile.php?id=61575193962939" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-light btn-sm rounded-circle me-2" href="https://twitter.com/solution_sid" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-light btn-sm rounded-circle me-2" href="https://www.linkedin.com/company/solution-innovation-district/" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-light btn-sm rounded-circle me-2" href="https://instagram.com/solutioninnovationdistrict?igshid=YmMyMTA2M2Y=" target="_blank"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-3 col-md-6 ps-5" data-aos="fade-up" data-aos-delay="300">
                <h5 class="text-white mb-4">Quick Links</h5>
                <div class="d-flex flex-column footer-link">
                    <a class="text-white mb-2 text-underline-hover" href="{{ url('/') }}"><i class="bi bi-arrow-right me-2"></i>Home</a>
                    <a class="text-white mb-2 text-underline-hover" href="about.html{{ route('user.about') }}"><i class="bi bi-arrow-right me-2"></i>About Us</a>
                    <a class="text-white mb-2 text-underline-hover" href="{{ route('user.digital-skills') }}"><i class="bi bi-arrow-right me-2"></i>digital-skills</a>
                    <a class="text-white mb-2 text-underline-hover" href="{{ route('user.news') }}"><i class="bi bi-arrow-right me-2"></i>News Desk</a>
                    <a class="text-white mb-2 text-underline-hover" href="{{ route('user.contact') }}"><i class="bi bi-arrow-right me-2"></i>Contact Us</a>
                    <a class="text-white mb-2 text-underline-hover" href="{{ route('user.web-development') }}" target="_blank"><i class="bi bi-arrow-right me-2"></i>web-development</a>
                </div>
            </div>

            <!-- Related Links -->
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <h5 class="text-white mb-4">Related Links</h5>
                <div class="d-flex flex-column footer-link">
                    <a class="text-white mb-2 text-underline-hover" href="{{ url('/') }}" target="_blank"><i class="bi bi-arrow-right me-2"></i>Webstack-Ict-Global</a>
                    <a class="text-white mb-2 text-underline-hover" href="{{ url('/') }}" target="_blank"><i class="bi bi-arrow-right me-2"></i>webstack Portal</a>
                </div>
            </div>
        </div>

    <!-- Bottom Bar -->
    <div class="container-fluid border-top text-center mt-4 py-3" style="background-color: #010963;">
        <small>
            &copy; 2025 Webstack-Ict-Global,Anambra State. All Rights Reserved.
            <br>
            Made  by 
            <a class="text-white text-decoration-underline" target="_blank">kiba-dev</a>
        </small>
    </div>
</div>
<!-- Footer End -->


    <!-- boostrapjs -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/waypoints/lib/jquery.waypoints.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/counterup2@1.0.7/dist/index.min.js"></script>
    <!-- Twitter Embed Script -->
     <script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>
    <!-- custom js -->
      <script src="{{ asset('assets/js/webstack.js') }}"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- aos -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script>
    AOS.init();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
    AOS.init({ once: true });
    </script>		
</body>
</html>