@extends('layouts.web-development')

@section('content')

<!-- Web Development Hero Section Start -->
<section class="webdev-hero text-white text-center py-5 wow fadeIn">
  <div class="container">
    <h1 class="display-4 fw-bold mb-3"><i class="fas fa-laptop-code me-2"></i>Web Development Services</h1>
    <p class="lead">We build modern, responsive websites for individuals and businesses. Let us bring your ideas to life!</p>
  </div>
</section>

<!-- Web Development Content Section Start -->
<section class="webdev-section py-5">
  <div class="container">
    <div class="row align-items-center">
      
      <!-- Left: Image/Illustration -->
      <div class="col-md-6 wow fadeInLeft">
        <img src="https://cdn-icons-png.flaticon.com/512/919/919827.png" alt="Web Dev" class="img-fluid rounded shadow">
      </div>

      <!-- Right: Text -->
      <div class="col-md-6 mt-4 mt-md-0 wow fadeInRight">
        <h2 class="text-primary fw-bold mb-3"><i class="fas fa-globe me-2"></i>Custom Websites</h2>
        <p class="text-dark">From landing pages to complex web platforms, we specialize in crafting clean, user-friendly websites tailored to your needs.</p>
        <ul class="list-unstyled mt-3">
          <li><i class="fas fa-check-circle text-success me-2"></i> Responsive and mobile-friendly</li>
          <li><i class="fas fa-check-circle text-success me-2"></i> SEO optimized structure</li>
          <li><i class="fas fa-check-circle text-success me-2"></i> Fast delivery & full support</li>
        </ul>
        <a href="#contact" class="btn btn-primary mt-4"><i class="fas fa-paper-plane me-2"></i>Request a Website</a>
      </div>
    </div>
  </div>
</section>

@endsection