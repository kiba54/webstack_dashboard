@extends('layouts.contact')

@section('content')

<!-- Hero Section with Background Image -->
<section class="contact-hero text-white d-flex align-items-center">
  <div class="container text-center">
      <h1 class="display-4 fw-bold mb-3">Contact Us for Any Inquiries</h1>
      <p class="lead">Whether it's about our programs, partnerships or volunteering – we're always ready to help.</p>
  </div>
</section>

<!-- Contact Form and Info Section -->
<div class="container-fluid contact-section py-5">
<div class="container py-5">
    <div class="row g-5 align-items-start">
        <!-- Contact Form -->
        <div class="col-lg-7 wow fadeInLeft" data-wow-delay="0.3s">
            <form action="#" method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <input type="text" name="honeypot_name" class="form-control form-control-lg contact-input" placeholder="Your Name" required>
                    </div>
                    <div class="col-md-6">
                        <input type="email" name="honeypot_email" class="form-control form-control-lg contact-input" placeholder="Your Email" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="honeypot_phone" class="form-control form-control-lg contact-input" placeholder="Phone Number" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="honeypot_subject" class="form-control form-control-lg contact-input" placeholder="Subject" required>
                    </div>
                    <div class="col-12">
                        <textarea name="honeypot_message" rows="6" class="form-control form-control-lg contact-input" placeholder="Your Message" required></textarea>
                    </div>
                    <div class="col-12 text-center">
                        <div class="g-recaptcha d-inline-block" data-sitekey="6Lfpm0YUAAAAAFVqsl9HF8xRH45j-95FhCz3Bgt"></div>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary w-100 py-3 contact-btn">Send Message</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Contact Info -->
        <div class="col-lg-5 wow fadeInRight" data-wow-delay="0.6s">
            <div class="contact-info-card mb-4 d-flex align-items-start">
                <div class="icon-box"><i class="fa fa-phone-alt"></i></div>
                <div class="ms-3">
                    <h5>Call / WhatsApp</h5>
                    <p class="mb-0">08105098919</p>
                </div>
            </div>
            <div class="contact-info-card mb-4 d-flex align-items-start">
                <div class="icon-box"><i class="fa fa-envelope-open"></i></div>
                <div class="ms-3">
                    <h5>Email</h5>
                    <p class="mb-0">WebstackIctGlobal@gmail.com</p>
                </div>
            </div>
            <div class="contact-info-card d-flex align-items-start">
                <div class="icon-box"><i class="fa fa-map-marker-alt"></i></div>
                <div class="ms-3">
                    <h5>Visit Us</h5>
                    <p class="mb-0">High-Tenstion Road Aroma Awka,Anambra State.</p>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection