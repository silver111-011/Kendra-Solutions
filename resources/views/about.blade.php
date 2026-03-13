@extends('layouts.app')

@section('content')

<!-- HERO/BANNER FOR ABOUT PAGE -->
<section class="text-white d-flex align-items-center"
    style="
        background: linear-gradient(rgba(11,60,93,0.85), rgba(11,60,93,0.85)),
        url('https://images.unsplash.com/photo-1507679799987-c73779587ccf');
        background-size: cover;
        background-position: center;
        min-height: 60vh;
    ">
    <div class="container text-center">
        <h1 class="fw-bold display-5">About Kendra Solutions</h1>
        <p class="lead mt-3">
            People First, Business Always. Delivering strategic HR solutions across Tanzania and Africa.
        </p>
    </div>
</section>

<!-- WHO WE ARE -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-md-6 mb-4">
                <img src="https://images.unsplash.com/photo-1522075469751-3a6694fb2f61" 
                     class="img-fluid rounded shadow" 
                     alt="HR Team">
            </div>

            <div class="col-md-6">
                <h2 class="fw-bold">Who We Are</h2>
                <p class="mt-3">
                    Kendra Solutions (T) Ltd is a Human Capital and HR Advisory firm committed 
                    to helping organizations manage their most valuable asset — their people. 
                    We go beyond traditional HR support by providing strategic, legal, and 
                    operational solutions that empower businesses to attract, manage, and retain top talent.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- MISSION & VISION -->
<section class="py-5" style="background:#F4F6F8">
    <div class="container text-center">
        <h2 class="fw-bold mb-5">Our Mission & Vision</h2>
        <div class="row g-4">

            <div class="col-md-6">
                <div class="card h-100 shadow-sm p-4">
                    <i class="bi bi-bullseye fs-1 text-primary"></i>
                    <h5 class="mt-3 fw-bold">Our Mission</h5>
                    <p class="small mt-2">
                        To provide businesses with comprehensive and compliant HR solutions 
                        that drive people performance and organizational success.
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card h-100 shadow-sm p-4">
                    <i class="bi bi-eye fs-1 text-primary"></i>
                    <h5 class="mt-3 fw-bold">Our Vision</h5>
                    <p class="small mt-2">
                        To become the leading HR partner of choice in Africa, 
                        recognized for innovation, integrity, and impact.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- OUR VALUES -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Our Core Values</h2>
        <div class="row g-4 text-center">

            <div class="col-md-3">
                <i class="bi bi-hand-thumbs-up fs-1 text-primary"></i>
                <h6 class="mt-3 fw-bold">Integrity</h6>
                <p class="small">We uphold honesty and fairness in everything we do.</p>
            </div>

            <div class="col-md-3">
                <i class="bi bi-lightning-charge fs-1 text-primary"></i>
                <h6 class="mt-3 fw-bold">Innovation</h6>
                <p class="small">We embrace new ideas to solve HR challenges efficiently.</p>
            </div>

            <div class="col-md-3">
                <i class="bi bi-people fs-1 text-primary"></i>
                <h6 class="mt-3 fw-bold">Collaboration</h6>
                <p class="small">We work closely with clients to deliver impactful solutions.</p>
            </div>

            <div class="col-md-3">
                <i class="bi bi-speedometer2 fs-1 text-primary"></i>
                <h6 class="mt-3 fw-bold">Excellence</h6>
                <p class="small">We deliver high-quality services consistently.</p>
            </div>

        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="py-5 text-white text-center" style="background:#0B3C5D">
    <div class="container">
        <h2 class="fw-bold">Partner With Us for HR Excellence</h2>
        <p class="mt-3">
            Let’s work together to build compliant, productive, and motivated teams.
        </p>
        <a href="/contact" class="btn btn-warning btn-lg mt-3">
            Contact Us Today
        </a>
    </div>
</section>

@endsection
