@extends('layouts.user')

@section('content')

<!-- Hero Section -->
<section class="hero-section d-flex align-items-center justify-content-center text-center text-white">
    <div class="container">
      <h1 class="display-4 fw-bold animate__animated animate__zoomIn">Welcome to Our Co-Working Space</h1>
      <p class="lead animate__animated animate__fadeInUp">Quiet. Connected. Community.</p>
    </div>
  </section>
  
  <!-- Co-Working Space Section -->
<section id="coworking" class="coworking-section py-5">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="fw-bold text-primary animate__animated animate__fadeInDown">Co-Working Space</h2>
        <p class="lead text-muted animate__animated animate__fadeInUp">A quiet space with free Wi-Fi, designed for your productivity and creativity.</p>
      </div>
  
      <div class="row align-items-center">
        <div class="col-md-6 animate__animated animate__fadeInLeft">
          <img src="{{ asset('assets/img/coworking-spacewebstack (3).jpg') }}" alt="Co-Working Space" class="img-fluid rounded shadow" />
        </div>
        <div class="col-md-6 animate__animated animate__fadeInRight">
          <h4 class="text-dark fw-semibold">Why Choose Our Space?</h4>
          <ul class="list-unstyled fs-5 mt-3">
            <li><i class="fas fa-wifi me-2 text-primary"></i>Free High-Speed Wi-Fi</li>
            <li><i class="fas fa-volume-mute me-2 text-primary"></i>Quiet and Focused Environment</li>
            <li><i class="fas fa-mug-hot me-2 text-primary"></i>Refreshments Available</li>
            <li><i class="fas fa-users me-2 text-primary"></i>Collaborative & Community-Friendly</li>
          </ul>
          <a href="#contact" class="btn btn-primary mt-4 px-4 py-2 rounded-pill">Book a Spot</a>
        </div>
      </div>
    </div>
  </section>

  @endsection