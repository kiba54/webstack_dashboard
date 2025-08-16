@extends('layouts.digital-skills')

@section('content')

<!--  Digital Skills Training  -->
<div class="container-fluid p-0">
    <div class="bg-primary py-5 bg-header text-center">
        <div class="container py-5">
            <h1 class="display-4 text-white animate__animated animate__zoomIn">
                Digital Skills Training
            </h1>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-4 mb-4">
            <img src="{{ asset('assets/img/digital-skills-training-1687268820.png') }}" alt="Training Image" class="img-fluid shadow">
        </div>
        <div class="col-lg-8">
            <div class="program-box">
                <p>The rapid advancement of digital technology has transformed industries and economies worldwide...</p>
                <p>Our Goals at Webstack ICT Global include:</p>
                <ul>
                    <li class="myli">Bridge the digital skills gap across communities
                        We are committed to closing the technology divide by providing accessible, hands-on training in high-demand digital skills.</li>
                    <li class="myli">Empower individuals for employability and entrepreneurship
                        Our programs are designed to equip learners with the tools they need to secure meaningful jobs or build their own tech-driven businesses.</li>
                    <li class="myli">Foster a culture of innovation and digital excellence
                        We nurture creativity and problem-solving through mentorship, collaborative learning, and exposure to real-world projects.</li>
                    <li class="myli">Drive socio-economic growth through technology
                        By developing tech talent and supporting digital transformation, we contribute to the sustainable development of our society and economy.
                        
                        </li>
                </ul>
            </div>
        </div>
    </div>

    <hr>
    <h2 class="section-title">OUR DIGITAL SKILLS COURESE</h2>

    <div class="program-box text-center">
        <h3>WEB-DEVELOPMENT</h3>
    </div>
    <div class="program-box text-center">
        <h3>FOREX-TREDING</h3>
    </div>
    <div class="program-box text-center">
        <h3>DATA-ANALYISIS</h3>
    </div>
    <div class="program-box text-center">
        <h3>GRAPHICS-DESIGNS</h3>
    </div>
</div>
<!--   Digital Skills Training end  -->
   @endsection