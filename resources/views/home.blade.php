@extends('layouts.app')

@section('content')

<!-- HERO SECTION -->
<section class="text-white d-flex align-items-center"
    style="
        background: linear-gradient(rgba(11,60,93,0.85), rgba(11,60,93,0.85)),
        url('https://images.unsplash.com/photo-1521737604893-d14cc237f11d');
        background-size: cover;
        background-position: center;
        min-height: 85vh;
    ">
    <div class="container text-center">
        <h1 class="fw-bold display-5">People First, Business Always.</h1>
        <p class="lead mt-3">
            Strategic Human Capital & HR Advisory solutions that help organizations
            attract talent, manage people, and stay compliant.
        </p>
        <a href="/contact" class="btn btn-warning btn-lg mt-4">
            Book a Consultation
        </a>
    </div>
</section>

<!-- TRUST SECTION -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-md-6 mb-4">
                <h2 class="fw-bold">Your Trusted HR Partner</h2>
                <p class="mt-3">
                    Kendra Solutions (T) Ltd partners with organizations to deliver
                    compliant, practical, and performance-driven HR solutions.
                </p>
                <p>
                    We help businesses reduce risk, improve productivity,
                    and build strong workplace cultures.
                </p>
            </div>

            <div class="col-md-6 text-center">
                <img src="https://images.unsplash.com/photo-1556761175-4b46a572b786"
                     class="img-fluid rounded shadow"
                     alt="HR Consulting Team">
            </div>

        </div>
    </div>
</section>

<!-- CORE SERVICES -->
<section class="py-5" style="background:#F4F6F8">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Our Core HR Solutions</h2>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card h-100 shadow-sm text-center p-4">
                    <i class="bi bi-people-fill fs-1 text-primary"></i>
                    <h5 class="mt-3">Recruitment & Talent Acquisition</h5>
                    <p class="small">
                        Structured hiring processes to attract and retain the right talent.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 shadow-sm text-center p-4">
                    <i class="bi bi-bar-chart-fill fs-1 text-primary"></i>
                    <h5 class="mt-3">Performance Management</h5>
                    <p class="small">
                        KPI frameworks and appraisal systems aligned to business goals.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 shadow-sm text-center p-4">
                    <i class="bi bi-shield-check fs-1 text-primary"></i>
                    <h5 class="mt-3">HR Advisory & Compliance</h5>
                    <p class="small">
                        Policy development, employee relations, and legal compliance support.
                    </p>
                </div>
            </div>

        </div>

        <div class="text-center mt-4">
            <a href="/services" class="btn btn-outline-primary">
                View All Services
            </a>
        </div>
    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Why Choose Kendra Solutions</h2>

        <div class="row g-4 text-center">

            <div class="col-md-3">
                <i class="bi bi-award fs-1 text-primary"></i>
                <h6 class="mt-3 fw-bold">Expert Guidance</h6>
                <p class="small">Experienced HR professionals you can trust.</p>
            </div>

            <div class="col-md-3">
                <i class="bi bi-shield-lock fs-1 text-primary"></i>
                <h6 class="mt-3 fw-bold">Risk Reduction</h6>
                <p class="small">Proactive HR and legal compliance.</p>
            </div>

            <div class="col-md-3">
                <i class="bi bi-graph-up-arrow fs-1 text-primary"></i>
                <h6 class="mt-3 fw-bold">Improved Productivity</h6>
                <p class="small">Performance-driven HR frameworks.</p>
            </div>

            <div class="col-md-3">
                <i class="bi bi-people fs-1 text-primary"></i>
                <h6 class="mt-3 fw-bold">People-Centered</h6>
                <p class="small">We put people at the heart of business.</p>
            </div>

        </div>
    </div>
</section>

<!-- HOW WE WORK -->
<section class="py-5" style="background:#F4F6F8">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">How We Work</h2>

        <div class="row text-center g-4">

            <div class="col-md-3">
                <div class="p-3">
                    <span class="badge bg-primary rounded-circle p-3">1</span>
                    <h6 class="mt-3 fw-bold">Consultation</h6>
                    <p class="small">Understand your business needs.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-3">
                    <span class="badge bg-primary rounded-circle p-3">2</span>
                    <h6 class="mt-3 fw-bold">Assessment</h6>
                    <p class="small">Review HR gaps and risks.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-3">
                    <span class="badge bg-primary rounded-circle p-3">3</span>
                    <h6 class="mt-3 fw-bold">Implementation</h6>
                    <p class="small">Deploy tailored HR solutions.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-3">
                    <span class="badge bg-primary rounded-circle p-3">4</span>
                    <h6 class="mt-3 fw-bold">Support</h6>
                    <p class="small">Ongoing advisory and improvement.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5 text-white text-center" style="background:#0B3C5D">
    <div class="container">
        <h2 class="fw-bold">Ready to Strengthen Your HR Function?</h2>
        <p class="mt-3">
            Let us help you build compliant, productive, and motivated teams.
        </p>
        <a href="/contact" class="btn btn-warning btn-lg mt-3">
            Contact Us Today
        </a>
    </div>
</section>

@endsection
