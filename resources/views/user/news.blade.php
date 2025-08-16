@extends('layouts.news')

@section('content')
<!-- Hero Section -->
<section class="bg-header text-white d-flex align-items-center justify-content-center text-center py-5">
<div class="container">
  <h1 class="display-4 animate__animated animate__zoomIn">Webstack News Desk</h1>
  <p class="lead">Stay up to date with the latest news, updates, and events happening at Webstack-Ict-Global.</p>
</div>
</section>

<!-- News Section -->
<section class="py-5" style="background-color: #e8eaf5;">
<div class="container">
  <div class="row g-5">
    <!-- Blog List -->
    <div class="col-lg-8">
      <div class="row g-4">
        <div class="col-md-6 wow animate__animated animate__fadeInUp" data-wow-delay="0.1s">
          <div class="card h-100 shadow-sm">
            <img src="{{ asset('assets/img/default_news_events.jpg') }}" class="card-img-top" alt="News Image">
            <div class="card-body">
              <span class="badge bg-primary mb-2">Press</span>
              <h5 class="card-title">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Facere, perferendis.</h5>
              <p class="card-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Iure ut possimus facilis sed labore quisquam impedit nemo odio nostrum fuga!....</p>
              <a href="#" class="btn btn-outline-primary btn-sm">Read More</a>
            </div>
          </div>
        </div>

        <div class="col-md-6 wow animate__animated animate__fadeInUp" data-wow-delay="0.3s">
            <div class="card h-100 shadow-sm">
              <img src="{{ asset('assets/img/default_news_events.jpg') }}" class="card-img-top" alt="News Image">
              <div class="card-body">
                <span class="badge bg-primary mb-2">Press</span>
                <h5 class="card-title">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Facere, perferendis.</h5>
                <p class="card-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Iure ut possimus facilis sed labore quisquam impedit nemo odio nostrum fuga!....</p>
                <a href="#" class="btn btn-outline-primary btn-sm">Read More</a>
              </div>
            </div>
          </div>

          <div class="col-md-6 wow animate__animated animate__fadeInUp" data-wow-delay="0.1s">
            <div class="card h-100 shadow-sm">
              <img src="{{ asset('assets/img/default_news_events.jpg') }}" class="card-img-top" alt="News Image">
              <div class="card-body">
                <span class="badge bg-primary mb-2">Press</span>
                <h5 class="card-title">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Facere, perferendis.</h5>
                <p class="card-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Iure ut possimus facilis sed labore quisquam impedit nemo odio nostrum fuga!....</p>
                <a href="#" class="btn btn-outline-primary btn-sm">Read More</a>
              </div>
            </div>
          </div>

          <div class="col-md-6 wow animate__animated animate__fadeInUp" data-wow-delay="0.3s">
            <div class="card h-100 shadow-sm">
              <img src="{{ asset('assets/img/default_news_events.jpg') }}" class="card-img-top" alt="News Image">
              <div class="card-body">
                <span class="badge bg-primary mb-2">Press</span>
                <h5 class="card-title">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Facere, perferendis.</h5>
                <p class="card-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Iure ut possimus facilis sed labore quisquam impedit nemo odio nostrum fuga!....</p>
                <a href="#" class="btn btn-outline-primary btn-sm">Read More</a>
              </div>
            </div>
          </div>
      </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
      <!-- Search -->
      <div class="mb-4">
        <div class="input-group">
          <input type="text" class="form-control" placeholder="Search news...">
          <button class="btn btn-primary"><i class="fas fa-search"></i></button>
        </div>
      </div>

      <!-- Facebook Plugin -->
      <h5 class="text-primary">Facebook</h5>
      <div class="fb-page"
       data-href="https://www.facebook.com/profile.php?id=61575193962939"
       data-tabs="timeline"
       data-width=""
       data-height="500"
       data-small-header="false"
       data-adapt-container-width="true"
       data-hide-cover="false"
       data-show-facepile="true">
    <blockquote cite="https://www.facebook.com/profile.php?id=61575193962939"
                class="fb-xfbml-parse-ignore">
      <a href="https://www.facebook.com/profile.php?id=61575193962939">Follow us on Facebook</a>
    </blockquote>
  </div>

     <!-- twitter -->
     <div class="mb-4">
        <h5 class="text-primary">Twitter</h5>
        <a class="twitter-timeline"
        href="https://twitter.com/AnetohV80745"
          data-height="400">
          Tweets by Webstack-Ict-Global
        </a>
      </div>
      
      </div>
    </div>
  </div>
</div>
</section>
 @endsection