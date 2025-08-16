@extends('layouts.user')

@section('content')
<!-- Hero Section -->
  <section class="hero-section d-flex align-items-center justify-content-center text-white text-center">
    <div class="container">
      <h1 class="display-4 animate__animated animate__fadeInDown">Welcome to Webstack ICT Global</h1>
      <p class="lead animate__animated animate__fadeInUp animate__delay-1s">Empowering the future through tech innovation</p>
    </div>
  </section>

  <!-- About Me Section -->
  <section class="about-section py-5">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6 mb-4 mb-md-0 animate__animated animate__fadeInLeft">
          <img src="{{ asset('assets/img/diverse-people-shoot_53876-52290.jpg') }}" alt="About Us" class="img-fluid rounded shadow">
        </div>
        <div class="col-md-6 animate__animated animate__fadeInRight">
          <h2 class="text-primary fw-bold">About Webstack ICT Global</h2>
          <p>We are passionate about building the next generation of web developers and digital professionals. Our programs focus on practical learning, innovation, and community building. Whether you're just starting out or looking to level up, we're here to guide your journey.</p>
          <ul class="list-unstyled">
            <li><i class="fas fa-check-circle text-primary me-2" ></i> Hands-on training programs</li>
            <li><i class="fas fa-check-circle text-primary me-2"></i> Supportive learning community</li>
            <li><i class="fas fa-check-circle text-primary me-2"></i> Real-world project experience</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

@endsection
