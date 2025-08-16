<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

  <!-- Animate.css -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

  <!-- AOS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">

  <!-- Owl Carousel -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"/>

  <title>Webstack-Ict-Global</title>
  <link rel="icon" href="{{ asset('assets/img/mainlogowebstack (2).PNG') }}">
  <link rel="stylesheet" href="{{ asset('assets/webstack-css/webstack.css') }}">
</head>

<body>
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

  <!-- Hero Section -->
  <div class="container-fluid p-0 position-relative">
    <div id="header-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
      <div class="carousel-inner">

        <!-- Slide 1 -->
        <div class="carousel-item active">
          <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d" class="d-block w-100" alt="RAISING THE ANAMBRA DIGITAL TRIBE">
          <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100">
            <div class="text-center container">
              <h1 class="display-3 fw-bold text-uppercase text-white animate__animated animate__fadeInDown">Raising the world's Digital Tribe</h1>
              <p class="lead text-white mb-4 animate__animated animate__fadeInUp">Taking advantage of technology to engage, train and empower youths in our society.</p>
              <a href="https://sidacademy.ng/" class="btn btn-primary btn-lg animate__animated animate__fadeInUp">
                Join Now <i class="fas fa-arrow-right ms-2"></i>
              </a>
            </div>
          </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item">
          <img src="{{ asset('assets/img/slider_image_01-1673117160.png') }}" class="d-block w-100" alt="Innovation Ecosystem">
          <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100">
            <div class="text-center container">
              <h1 class="display-3 fw-bold text-uppercase text-white animate__animated animate__fadeInDown">Building an Innovative Ecosystem</h1>
              <p class="lead text-white mb-4 animate__animated animate__fadeInUp">Taking Africans to the world and attracting the world to Africans.</p>
            </div>
          </div>
        </div>

        <!-- Slide 3 -->
        <div class="carousel-item">
          <img src="https://images.unsplash.com/photo-1517430816045-df4b7de11d1d" class="d-block w-100" alt="Job Creation">
          <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100">
            <div class="text-center container">
              <h1 class="display-3 fw-bold text-uppercase text-white animate__animated animate__fadeInDown">Enabling Job & Wealth Creation</h1>
              <p class="lead text-white mb-4 animate__animated animate__fadeInUp">Through youth empowerment, education, and innovation.</p>
            </div>
          </div>
        </div>

        <!-- Slide 4 -->
        <div class="carousel-item">
          <img src="{{ asset('assets/img/digital-skills-training-1687268820.png') }}" class="d-block w-100" alt="Digital Tribe Academy">
          <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100">
            <div class="text-center container">
              <h1 class="display-3 fw-bold text-uppercase text-white animate__animated animate__fadeInDown">Learn & Grow with Webstack-Ict-Global</h1>
              <p class="lead text-white mb-4 animate__animated animate__fadeInUp">Equip yourself with in-demand digital skills through our brand.</p>
              <a href="#" class="btn btn-primary btn-lg animate__animated animate__fadeInUp">
                Join Now <i class="fas fa-arrow-right ms-2"></i>
              </a>
            </div>
          </div>
        </div>

      </div>
      
          <!-- Carousel Controls -->
<button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
  <span class="visually-hidden">Previous</span>
</button>
<button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
  <span class="carousel-control-next-icon" aria-hidden="true"></span>
  <span class="visually-hidden">Next</span>
</button>
<!-- Carousel End -->
</div>
<!-- end of herosction -->

<!-- Statistics Section Start -->
<div class="container-fluid py-5" style="background-color: #e8eaf5;">
  <div class="container py-5">
    <div class="row g-4">
      @foreach([['users', 'Happy Clients'], ['check', 'Projects Done'], ['award', 'Win Awards']] as [$icon, $title])
        <div class="col-lg-4 col-md-6">
          <div class="stat-card animate__animated animate__fadeInUp">
            <div class="stat-icon bg-white">
              <i class="fa fa-{{ $icon }} text-primary fs-3"></i>
            </div>
            <div>
              <h5 class="text-light mb-1">{{ $title }}</h5>
              <h2 class="text-white counter-up">12345</h2>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>
<!-- Statistics Section End -->

<!-- News Carousel Section -->
<section class="news-snippet-section py-5">
  <div class="container">
    <div id="newsCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
      <div class="carousel-inner">
        @foreach([
          ['April 10, 2025', 'First News Headline Goes Here'],
          ['April 12, 2025', 'Second News Headline Is Also Great'],
          ['April 15, 2025', 'Another Important Update for Users']
        ] as $index => [$date, $headline])
        <div class="carousel-item @if($index == 0) active @endif">
          <div class="news-snippet-item d-flex align-items-end text-white rounded shadow-lg"
               style="background-image: url('https://images.unsplash.com/photo-1519389950473-47ba0277781c'); background-size: cover; background-position: center; height: 300px;">
            <div class="news-snippet-item-overlay bg-dark bg-opacity-50 p-4 w-100">
              <small>{{ $date }}</small>
              <strong class="d-block">{{ $headline }}</strong>
              <a href="#" class="btn btn-light btn-sm mt-2">Read more</a>
            </div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </div>
</section>
<!-- News Carousel Section end -->

<!-- About Section Start -->
<div class="container-fluid py-5" style="background-color: #e8eaf5;">
  <div class="container py-5">
    <div class="row g-5 align-items-center">
      <!-- Text Content -->
      <div class="col-lg-7" data-aos="fade-right" data-aos-duration="1000">
        <div class="section-title pb-3 mb-4">
          <h5 class="fw-bold text-uppercase text-black" style="font-size: 3rem;">Who we are</h5>
          <h1 class="mb-4 fw-semibold text-primary" style="font-size: 1.5rem;">Webstack ICT Global.</h1>
        </div>
        <p class="text-black mb-3">
          <strong>Webstack ICT Global</strong> is a forward-thinking technology company specializing in software and web development.
          We are not just a service provider — we are a hub of innovation and empowerment.
        </p>
        <p class="text-dark">
          We train, incubate, mentor, and support the digital tribe. We provide services and innovative solutions for our prospects.
        </p>
      </div>

      <!-- Image -->
      <div class="col-lg-5" data-aos="fade-left" data-aos-duration="1000">
        <div class="position-relative rounded overflow-hidden shadow-lg">
          <img src="{{ asset('assets/img/webstack image.jpg') }}" class="img-fluid w-100 h-100" style="object-fit: cover; border-radius: 1rem;">
        </div>
      </div>
    </div>

    <!-- Call-to-Action Buttons -->
    <div class="row g-3 mt-5">
      @foreach(['Forex Trading', 'Internet Security & Ethical Hacking', 'Web Development', 'Data Analysis'] as $index => $label)
        <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="{{ 200 + ($index * 200) }}">
          <a class="btn btn-outline-primary w-100 py-4 px-3" style="border-color: #010963; color: #010963;">
            {{ $label }}
          </a>
        </div>
      @endforeach
    </div>
  </div>
</div>
<!-- About Section End -->

<!-- Pricing Plan Start -->
<div class="container-fluid py-0 wow fadeInUp" data-wow-delay="0.1s" style="background-color: #f9f9ff;">
    <div class="container py-5">
        <div class="row g-4">
            <!-- Focus -->
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card-custom text-center">
                    <div class="card-header-custom py-4 px-3 mb-3">
                        <h3 class="mb-0">Focus</h3>
                    </div>
                    <div class="p-4">
                        <div class="icon-style mb-3">
                            <i class="bi bi-bullseye"></i>
                        </div>
                        <p class="text-muted">
                            At Webstack ICT Global, our focus is twofold: to build reliable,
                            scalable software and web-based solutions for clients across 
                            various industries, and to nurture the next generation of digital
                            professionals. We are committed to blending service and skill-building
                            by offering real-world training in forex trading, cybersecurity, 
                            ethical hacking, web and app development, data analysis, UI/UX,
                            and graphic design. Our aim is to bridge the gap between technology 
                            and opportunity.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Vision -->
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
                <div class="card-custom text-center">
                    <div class="card-header-custom py-4 px-3 mb-3">
                        <h3 class="mb-0">Vision</h3>
                    </div>
                    <div class="p-4">
                        <div class="icon-style mb-3">
                            <i class="bi bi-brightness-high text-warning"></i>
                        </div>
                        <p class="text-muted">
                            We envision a future where technology is a driving force for empowerment and innovation. Webstack ICT
                            Global seeks to be a leading name in digital transformation not just through the solutions we create,
                            but through the lives we impact. By equipping individuals with practical tech skills and mentoring them 
                            into confident professionals, we strive to build a global network of forward-thinking creators, problem solvers, and tech leaders.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Mission -->
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="600">
                <div class="card-custom text-center">
                    <div class="card-header-custom py-4 px-3 mb-3">
                        <h3 class="mb-0">Mission</h3>
                    </div>
                    <div class="p-4">
                        <div class="icon-style mb-3">
                            <i class="bi bi-rocket-takeoff text-danger"></i>
                        </div>
                        <p class="text-muted">
                            Our mission is to deliver top-tier digital services while shaping a community of
                            empowered learners and innovators. Through hands-on mentorship, project-based
                            training, and cutting-edge educational programs, we aim to make advanced digital
                            skills accessible to all. At Webstack ICT Global, we are passionate about helping
                            individuals and businesses unlock their full potential in today’s fast-paced digital
                            world.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Values -->
        <div class="row g-4 mt-5">
            <div class="col-lg-12" data-aos="zoom-in-up" data-aos-delay="300">
                <div class="card-custom text-center">
                    <div class="card-header-custom py-4 px-3 mb-4">
                        <h3 class="mb-0">Values</h3>
                    </div>
                    <div class="p-4">
                        <div class="icon-style mb-3">
                            <i class="bi bi-compass text-success"></i>
                        </div>
                        <h5 class="text-uppercase fw-bold mb-4">I. I. E. E</h5>
                        <div class="row text-start px-lg-5">
                            <div class="col-md-3 mb-3">
                                <h6><strong>Innovation</strong></h6>
                                <p class="text-muted">We embrace creativity and technology to deliver forward-thinking solutions.</p>
                            </div>
                            <div class="col-md-3 mb-3">
                                <h6><strong>Integrity</strong></h6>
                                <p class="text-muted">We operate with honesty, transparency, and strong ethical principles.</p>
                            </div>
                            <div class="col-md-3 mb-3">
                                <h6><strong>Empowerment</strong></h6>
                                <p class="text-muted">We equip individuals with the skills and confidence to succeed.</p>
                            </div>
                            <div class="col-md-3 mb-3">
                                <h6><strong>Excellence</strong></h6>
                                <p class="text-muted">We strive for the highest standards in our work and training programs.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<!-- Pricing Plan End -->

<!-- Features Start -->
<!-- Features Section Start -->
<div id="what-we-do" class="container-fluid py-5" style="background-color: #e8eaf5;">
    <div class="container py-5">
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 900px;" data-aos="fade-up">
            <h5 class="fw-bold text-uppercase" style="color: #010963;">What We Do</h5>
            <h1 class="mb-0 text-dark d-none">Building and stimulating the innovation ecosystem in Anambra</h1>
        </div>

        <div class="row mb-4 align-items-center">
            <div class="col-lg-5" data-aos="zoom-in">
                <div class="position-relative h-100 rounded overflow-hidden shadow-lg">
                    <img class="w-100 h-100" src="{{ asset('assets/img/friends-looking-tablet_53876-79694.jpg') }}" style="object-fit: cover;">
                </div>
            </div>
            <div class="col-lg-7" data-aos="fade-left">
                <h4 style="color: #010963;">
                    At Webstack ICT Global, we combine technology and education to drive innovation and personal growth. We build reliable digital solutions that help businesses grow, while also empowering individuals through practical, hands-on training.
                </h4>
                <p>
                    Our work bridges the gap between technical services and human development, providing both expert support for clients and career-building opportunities for learners. By integrating mentorship, real-world projects, and modern tools, we ensure that every solution we deliver and every skill we teach makes a meaningful impact.
                </p>
                <p>This involves:</p>
            </div>
        </div>
<!-- Features End -->


          <!-- Services Cards Start -->
        <div class="row g-5">
            <!-- CARD 1 -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="bg-white rounded p-4 h-100 shadow-sm border-top border-4" style="border-color: #010963;">
                    <div class="icon-box rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; background-color:#010963;">
                        <i class="fa-brands fa-uncharted text-light"></i>
                    </div>
                    <h5 class="text-dark">Software & Web Development</h5>
                    <p class="text-muted">
                        We design and develop dynamic websites, custom software, and web applications tailored to meet the specific needs of businesses and individuals. Our solutions are built for performance, security, and scalability.
                    </p>
                </div>
            </div>

            <!-- CARD 2 -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="bg-white rounded p-4 h-100 shadow-sm border-top border-4" style="border-color: #010963;">
                    <div class="icon-box rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; background-color:#010963;">
                        <i class="fa-solid fa-shield-halved text-light"></i>
                    </div>
                    <h5 class="text-dark">Cybersecurity & Ethical Hacking</h5>
                    <p class="text-muted">
                        We train individuals in internet security, ethical hacking, and how to protect systems from threats. Our program prepares students to identify vulnerabilities and defend against cyber attacks.
                    </p>
                </div>
            </div>

            <!-- CARD 3 -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="bg-white rounded p-4 h-100 shadow-sm border-top border-4" style="border-color: #010963;">
                    <div class="icon-box rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; background-color:#010963;">
                        <i class="fa-solid fa-chart-simple text-light"></i>
                    </div>
                    <h5 class="text-dark">Forex Trading Education</h5>
                    <p class="text-muted">
                        We provide in-depth training on the foreign exchange market. From beginner to advanced levels, students learn trading strategies, market analysis, and risk management to become confident traders.
                    </p>
                </div>
            </div>

            <!-- CARD 4 -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="bg-white rounded p-4 h-100 shadow-sm border-top border-4" style="border-color: #010963;">
                    <div class="icon-box rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; background-color:#010963;">
                        <i class="fa-solid fa-chart-pie text-light"></i>
                    </div>
                    <h5 class="text-dark">Data Analysis Training</h5>
                    <p class="text-muted">
                        Our data analysis program teaches how to collect, process, and interpret data using modern tools. Students gain the ability to extract insights and support business decision-making with data-driven solutions.
                    </p>
                </div>
            </div>

            <!-- CARD 5 -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                <div class="bg-white rounded p-4 h-100 shadow-sm border-top border-4" style="border-color: #010963;">
                    <div class="icon-box rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; background-color:#010963;">
                        <i class="fa-solid fa-pen text-light"></i>
                    </div>
                    <h5 class="text-dark">Graphic Design</h5>
                    <p class="text-muted">
                        We deliver professional branding and visual content including logos, flyers, banners, and digital media designs that make your brand stand out.
                    </p>
                </div>
            </div>

            <!-- CARD 6 -->
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
                <div class="bg-white rounded p-4 h-100 shadow-sm border-top border-4" style="border-color: #010963;">
                    <div class="icon-box rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; background-color:#010963;">
                        <i class="fa-solid fa-person-military-to-person text-light"></i>
                    </div>
                    <h5 class="text-dark">Tech Mentorship & Career Guidance</h5>
                    <p class="text-muted">
                        We mentor aspiring tech professionals through structured learning paths, hands-on projects, and personal coaching — helping them grow from beginner to job-ready experts.
                        <br>
                        <a href="page/contact.html" class="text-primary">Contact us here</a>.
                    </p>
                </div>
            </div>
        </div>
        <!-- Services Cards End -->
    </div>
</div>
<!-- Features Section End -->

<!-- Get Involved Start -->
<div id="get-involved" class="bg-dark-blue">
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
                <h5 class="fw-bold text-white text-uppercase">Get Involved</h5>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                    <a href="#contact" class="custom-involve-card">
                        Hire Our Talents
                    </a>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.4s">
                    <a href="#events" class="custom-involve-card">
                        Attend Our Workshops & Events
                    </a>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.6s">
                    <a href="#trainings" class="custom-involve-card">
                        Enroll in a Training Program
                    </a>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.8s">
                    <a href="#partner" class="custom-involve-card">
                        Partner With Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Get Involved End -->

<!-- Services Section Start -->
<section class="py-5" style="background-color: #e8eaf5;">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h5 class="fw-bold text-uppercase" style="color: #010963;">Our Programs & Services</h5>
            <!-- Optional Title -->
            <!-- <h1 class="mb-0 text-dark">Building and stimulating the innovation ecosystem in Anambra</h1> -->
        </div>

        <div class="row g-4">
            <!-- Service Card Start -->
            <div class="col-lg-4 col-md-6">
                <div class="service-box animate__animated animate__fadeInUp" style="--delay: .2s;">
                    <div class="icon"><i class="fas fa-briefcase"></i></div>
                    <h5>Internship & Job Placement Support</h5>
                    <!-- <a href="#!" class="btn btn-light btn-circle"><i class="bi bi-arrow-right text-primary"></i></a> -->
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="service-box animate__animated animate__fadeInUp" style="--delay: .4s;">
                    <div class="icon"><i class="fas fa-handshake"></i>/i></div>
                    <h5> Business Partnerships & Collaboration</h5>
                    <!-- <a href="#!" class="btn btn-light btn-circle"><i class="bi bi-arrow-right text-primary"></i></a> -->
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="service-box animate__animated animate__fadeInUp" style="--delay: .6s;">
                    <div class="icon"><i class="fas fa-chalkboard-teacher"></i></div>
                    <h5>Tech Mentorship & Career Coaching</h5>
                    <!-- <a href="#!" class="btn btn-light btn-circle"><i class="bi bi-arrow-right text-primary"></i></a> -->
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="service-box animate__animated animate__fadeInUp" style="--delay: .8s;">
                    <div class="icon"><i class="fa fa-cogs"></i></div>
                    <h5>Open Innovation & Community</h5>
                   
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="service-box animate__animated animate__fadeInUp" style="--delay: 1s;">
                    <div class="icon"><i class="fa fa-coins"></i></div>
                    <h5>Startup Investment</h5>
                    
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="service-box animate__animated animate__fadeInUp" style="--delay: 1.2s;">
                    <div class="icon"><i class="fa fa-briefcase"></i></div>
                    <h5>Co-Working Space</h5>
                    
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="service-box animate__animated animate__fadeInUp" style="--delay: 1.4s;">
                    <div class="icon"><i class="fa fa-sitemap"></i></div>
                    <h5>Consulting & Outsourcing</h5>
                    
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="service-box animate__animated animate__fadeInUp" style="--delay: 1.6s;">
                    <div class="icon"><i class="fa fa-cubes"></i></div>
                    <h5>Innovation Support Programs</h5>
                    
                </div>
            </div>

            <!-- Contact Card -->
            <div class="col-lg-4 col-md-6">
                <div class="contact-card animate__animated animate__fadeInUp" style="--delay: 1.8s;">
                    <h4 class="text-white mb-3">Get in Touch</h4>
                    <p class="text-white">Reach out to us for any inquiries or clarifications about our programs.</p>
                    <a href="page/contact.html" class="btn btn-light text-primary">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Services Section End -->

<!-- Testimonials Section -->
<section class="testimonials-section py-5 text-white text-center" style="background-color: #010963;">
    <div class="container">
      <h5 class="text-uppercase text-white">Testimonials</h5>
      <h2 class="mb-4">What people are saying...</h2>
  
      <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
        <div class="carousel-inner">
  
          <div class="carousel-item active">
            <div class="testimonial-card bg-white text-dark p-4 rounded shadow mx-auto" style="max-width: 600px;">
              <p>"Lorem ipsum dolor sit amet consectetur adipisicing elit. Ad sunt earum laboriosam aliquid unde officia?..."</p>
              <h4 class="mt-3 fw-bold text-primary">— Chukwuebuka Oguno</h4>
            </div>
          </div>
  
          <div class="carousel-item">
            <div class="testimonial-card bg-white text-dark p-4 rounded shadow mx-auto" style="max-width: 600px;">
              <p>"Lorem ipsum dolor sit amet consectetur adipisicing elit. Explicabo architecto error iure enim officiis et!..."</p>
              <h4 class="mt-3 fw-bold text-primary">— Ifeoma Nwogbo</h4>
            </div>
          </div>
  
          <div class="carousel-item">
            <div class="testimonial-card bg-white text-dark p-4 rounded shadow mx-auto" style="max-width: 600px;">
              <p>"Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatum, at autem. Nostrum necessitatibus iusto ipsam!..."</p>
              <h4 class="mt-3 fw-bold text-primary">— Ifeyinwa Umeh</h4>
            </div>
          </div>
  
        </div>
      </div>
    </div>
  </section>
<!-- Testimonial End -->

   <!-- Gallery Start -->
<div class="container-fluid py-5 bg-light wow fadeInUp" data-wow-delay="0.1s" style="background-color: #e8eaf5;">
    <div class="container py-5">
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
            <h5 class="fw-bold text-uppercase" style="color: #010963;">Photo Highlights</h5>
        </div>

        <div class="row g-4 justify-content-center">
            <!-- Repeat this card for each image -->
            <div class="col-lg-2 col-md-4 col-6 wow zoomIn" data-wow-delay="0.2s">
                <div class="gallery-card rounded overflow-hidden shadow-lg bg-white" style="border: 2px solid #010963;">
                    <div class="gallery-img-div" style="
                        background-image: url('/assets/img/diverse-people-shoot_53876-52290.jpg');
                        background-size: cover;
                        background-position: center;
                        height: 180px;
                        width: 100%;
                        transition: transform 0.5s ease;
                    "></div>
                    <div class="text-center px-2 py-2" style="background-color: #e8eaf5; height: 100px; overflow: hidden;">
                        <p class="small text-dark fw-bold text-truncate">Lorem, ipsum dolor.</p>
                        <a class="btn btn-sm btn-primary rounded-circle lightbox-image" 
                           style="background-color: #010963;" 
                           data-fancybox="gallery" 
                           data-caption="mqwklcNKJDSCNKMLKMLL,L,LXSLMLSLKMLSMLKMSK."
                           title="View full photo"
                           href="/assets/img/diverse-people-shoot_53876-52290.jpg">
                            <i class="fa fa-search-plus"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Second Card -->
            <div class="col-lg-2 col-md-4 col-6 wow zoomIn" data-wow-delay="0.2s">
                <div class="gallery-card rounded overflow-hidden shadow-lg bg-white" style="border: 2px solid #010963;">
                    <div class="gallery-img-div" style="
                        background-image: url('/assets/img/african-brazilian-family-posing-photo-outside_804687-1210.jpg');
                        background-size: cover;
                        background-position: center;
                        height: 180px;
                        width: 100%;
                        transition: transform 0.5s ease;
                    "></div>
                    <div class="text-center px-2 py-2" style="background-color: #e8eaf5; height: 100px; overflow: hidden;">
                        <p class="small text-dark fw-bold text-truncate">Lorem, ipsum dolor.</p>
                        <a class="btn btn-sm btn-primary rounded-circle lightbox-image" 
                           style="background-color: #010963;" 
                           data-fancybox="gallery" 
                           data-caption="mqwklcNKJDSCNKMLKMLL,L,LXSLMLSLKMLSMLKMSK."
                           title="View full photo"
                           href="/assets/img/african-brazilian-family-posing-photo-outside_804687-1210.jpg">
                            <i class="fa fa-search-plus"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Third Card -->
            <div class="col-lg-2 col-md-4 col-6 wow zoomIn" data-wow-delay="0.2s">
                <div class="gallery-card rounded overflow-hidden shadow-lg bg-white" style="border: 2px solid #010963;">
                    <div class="gallery-img-div" style="
                        background-image: url('/assets/img/group-friends-selfie-with-club-party-celebration-birthday-new-years-event-influencer-memories-social-media-profile-picture-with-concert-diversity-technology-connection_590464-355357.jpg');
                        background-size: cover;
                        background-position: center;
                        height: 180px;
                        width: 100%;
                        transition: transform 0.5s ease;
                    "></div>
                    <div class="text-center px-2 py-2" style="background-color: #e8eaf5; height: 100px; overflow: hidden;">
                        <p class="small text-dark fw-bold text-truncate">Lorem, ipsum dolor.</p>
                        <a class="btn btn-sm btn-primary rounded-circle lightbox-image" 
                           style="background-color: #010963;" 
                           data-fancybox="gallery" 
                           data-caption="mqwklcNKJDSCNKMLKMLL,L,LXSLMLSLKMLSMLKMSK."
                           title="View full photo"
                           href="/assets/img/group-friends-selfie-with-club-party-celebration-birthday-new-years-event-influencer-memories-social-media-profile-picture-with-concert-diversity-technology-connection_590464-355357.jpg">
                            <i class="fa fa-search-plus"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Fourth Card -->
            <div class="col-lg-2 col-md-4 col-6 wow zoomIn" data-wow-delay="0.2s">
                <div class="gallery-card rounded overflow-hidden shadow-lg bg-white" style="border: 2px solid #010963;">
                    <div class="gallery-img-div" style="
                        background-image: url('/assets/img/portrait-family-smiling-enjoying-evening-outdoors-their-terrace-concept-love-family-fun_592794-2236.jpg');
                        background-size: cover;
                        background-position: center;
                        height: 180px;
                        width: 100%;
                        transition: transform 0.5s ease;
                    "></div>
                    <div class="text-center px-2 py-2" style="background-color: #e8eaf5; height: 100px; overflow: hidden;">
                        <p class="small text-dark fw-bold text-truncate">Lorem, ipsum dolor.</p>
                        <a class="btn btn-sm btn-primary rounded-circle lightbox-image" 
                           style="background-color: #010963;" 
                           data-fancybox="gallery" 
                           data-caption="mqwklcNKJDSCNKMLKMLL,L,LXSLMLSLKMLSMLKMSK."
                           title="View full photo"
                           href="/assets/img/portrait-family-smiling-enjoying-evening-outdoors-their-terrace-concept-love-family-fun_592794-2236.jpg">
                            <i class="fa fa-search-plus"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Fifth Card -->
            <div class="col-lg-2 col-md-4 col-6 wow zoomIn" data-wow-delay="0.2s">
                <div class="gallery-card rounded overflow-hidden shadow-lg bg-white" style="border: 2px solid #010963;">
                    <div class="gallery-img-div" style="
                        background-image: url('/assets/img/diverse-people-shoot_53876-52290.jpg');
                        background-size: cover;
                        background-position: center;
                        height: 180px;
                        width: 100%;
                        transition: transform 0.5s ease;
                    "></div>
                    <div class="text-center px-2 py-2" style="background-color: #e8eaf5; height: 100px; overflow: hidden;">
                        <p class="small text-dark fw-bold text-truncate">Lorem, ipsum dolor.</p>
                        <a class="btn btn-sm btn-primary rounded-circle lightbox-image" 
                           style="background-color: #010963;" 
                           data-fancybox="gallery" 
                           data-caption="mqwklcNKJDSCNKMLKMLL,L,LXSLMLSLKMLSMLKMSK."
                           title="View full photo"
                           href="/assets/img/diverse-people-shoot_53876-52290.jpg">
                            <i class="fa fa-search-plus"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sixth Card -->
            <div class="col-lg-2 col-md-4 col-6 wow zoomIn" data-wow-delay="0.2s">
                <div class="gallery-card rounded overflow-hidden shadow-lg bg-white" style="border: 2px solid #010963;">
                    <div class="gallery-img-div" style="
                        background-image: url('/assets/img/african-brazilian-family-posing-photo-outside_804687-1210.jpg');
                        background-size: cover;
                        background-position: center;
                        height: 180px;
                        width: 100%;
                        transition: transform 0.5s ease;
                    "></div>
                    <div class="text-center px-2 py-2" style="background-color: #e8eaf5; height: 100px; overflow: hidden;">
                        <p class="small text-dark fw-bold text-truncate">Lorem, ipsum dolor.</p>
                        <a class="btn btn-sm btn-primary rounded-circle lightbox-image" 
                           style="background-color: #010963;" 
                           data-fancybox="gallery" 
                           data-caption="mqwklcNKJDSCNKMLKMLL,L,LXSLMLSLKMLSMLKMSK."
                           title="View full photo"
                           href="/assets/img/african-brazilian-family-posing-photo-outside_804687-1210.jpg">
                            <i class="fa fa-search-plus"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Seventh Card -->
            <div class="col-lg-2 col-md-4 col-6 wow zoomIn" data-wow-delay="0.2s">
                <div class="gallery-card rounded overflow-hidden shadow-lg bg-white" style="border: 2px solid #010963;">
                    <div class="gallery-img-div" style="
                        background-image: url('/assets/img/webstack%20image.jpg');
                        background-size: cover;
                        background-position: center;
                        height: 180px;
                        width: 100%;
                        transition: transform 0.5s ease;
                    "></div>
                    <div class="text-center px-2 py-2" style="background-color: #e8eaf5; height: 100px; overflow: hidden;">
                        <p class="small text-dark fw-bold text-truncate">Lorem, ipsum dolor.</p>
                        <a class="btn btn-sm btn-primary rounded-circle lightbox-image" 
                           style="background-color: #010963;" 
                           data-fancybox="gallery" 
                           data-caption="HSHSHSHSHSSHSHSHHS"
                           title="View full photo"
                           href="/assets/img/webstack%20image.jpg">
                            <i class="fa fa-search-plus"></i>
                        </a>
                    </div>
                </div>
            </div>
            <!-- End card -->
        </div>
    </div>
</div>
<!-- Gallery End -->


<!-- Blog Section Start -->
<div class="container-fluid py-5" style="background-color: #e8eaf5;">
  <div class="container py-5">
    <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 900px;">
      <h5 class="fw-bold text-uppercase" style="color: #010963;">Events & News</h5>
      <h1 class="mb-0" style="color: #010963;">Learn about our events. <br> Read the latest updates from our Newsdesk & Blog</h1>
    </div>
    <div class="row justify-content-center g-5">

      <!-- START BLOG ITEM -->
      <div class="col-lg-4 wow animate__animated animate__fadeInUp" data-wow-delay="0.2s">
        <div class="blog-item shadow-lg border-0 rounded-4 overflow-hidden" style="background-color: white; transition: transform 0.3s;">
          <div class="blog-img position-relative overflow-hidden">
            <img class="img-fluid w-100" src="{{ asset('assets/img/default_news_events.jpg') }}" alt="">
            <a class="position-absolute top-0 start-0 bg-primary text-white px-3 py-2 rounded-end mt-4" href="#">Press</a>
          </div>
          <div class="p-4">
            <h4 class="mb-3" style="color: #010963;">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Facere, perferendis.</h4>
            <p class="text-muted">Lorem ipsum dolor sit amet consectetur adipisicing elit. Iure ut possimus facilis sed labore quisquam impedit nemo odio nostrum fuga!.</p>
            <a class="text-uppercase fw-bold" href="{{ route('user.news') }}" style="color: #010963;">Read More <i class="bi bi-arrow-right"></i></a>
          </div>
        </div>
      </div>

      <div class="col-lg-4 wow animate__animated animate__fadeInUp" data-wow-delay="0.2s">
        <div class="blog-item shadow-lg border-0 rounded-4 overflow-hidden" style="background-color: white; transition: transform 0.3s;">
          <div class="blog-img position-relative overflow-hidden">
            <img class="img-fluid w-100" src="{{ asset('assets/img/default_news_events.jpg') }}" alt="">
            <a class="position-absolute top-0 start-0 bg-primary text-white px-3 py-2 rounded-end mt-4" href="#">Press</a>
          </div>
          <div class="p-4">
            <h4 class="mb-3" style="color: #010963;">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Facere, perferendis.</h4>
            <p class="text-muted">Lorem ipsum dolor sit amet consectetur adipisicing elit. Iure ut possimus facilis sed labore quisquam impedit nemo odio nostrum fuga!.</p>
            <a class="text-uppercase fw-bold" href="{{ route('user.news') }}" style="color: #010963;">Read More <i class="bi bi-arrow-right"></i></a>
          </div>
        </div>
      </div>

      <div class="col-lg-4 wow animate__animated animate__fadeInUp" data-wow-delay="0.2s">
        <div class="blog-item shadow-lg border-0 rounded-4 overflow-hidden" style="background-color: white; transition: transform 0.3s;">
          <div class="blog-img position-relative overflow-hidden">
            <img class="img-fluid w-100" src="{{ asset('assets/img/default_news_events.jpg') }}" alt="">
            <a class="position-absolute top-0 start-0 bg-primary text-white px-3 py-2 rounded-end mt-4" href="#">Press</a>
          </div>
          <div class="p-4">
            <h4 class="mb-3" style="color: #010963;">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Facere, perferendis.</h4>
            <p class="text-muted">Lorem ipsum dolor sit amet consectetur adipisicing elit. Iure ut possimus facilis sed labore quisquam impedit nemo odio nostrum fuga!.</p>
            <a class="text-uppercase fw-bold" href="{{ route('user.news') }}" style="color: #010963;">Read More <i class="bi bi-arrow-right"></i></a>
          </div>
        </div>
      </div>
      <!-- END BLOG ITEM -->

    </div>
  </div>
</div>
<!-- Blog Section End -->

<!-- The rest of your code remains unchanged (footer, scripts, etc.) -->

  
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