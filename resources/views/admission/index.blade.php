@extends('layouts.base')

@section('title', 'Experience the New Era of Experiential learning')
@section('body-attributes', '')

@section('head')
    <meta content="" name="keywords">
    <meta content="" name="description">
    <!-- Lato + Montserrat, self-hosted -->
    <link rel="stylesheet" href="{{ asset('fonts/admission/fonts.css') }}">
    <link rel="stylesheet" href="{{ versioned_asset('css/enquiry/enquiry.css') }}">
    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-5.15.4/css/all.css') }}" />
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <!-- Libraries Stylesheet -->
    <link href="{{ asset('vendor/admission/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/admission/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('css/admission/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admission/style.css') }}" rel="stylesheet">
@endsection

@section('body')
<!-- Topbar Start -->
    <div class="container-fluid topbar bg-secondary d-none d-xl-block w-100">
        <div class="container">
            <div class="row gx-0 align-items-center" style="height: 45px;">
                <div class="col-lg-6 text-center text-lg-start mb-lg-0">
                    <div class="d-flex align-items-center justify-content-start">
                        <a target="_blank" href="https://www.facebook.com/raisesmart2024"
                            class="btn btn-light btn-sm-square rounded-circle me-3"><i class="fab fa-facebook-f"></i></a>
                        <a target="_blank" href="https://www.youtube.com/@raisesmart2024"
                            class="btn btn-light btn-sm-square rounded-circle me-3"><i class="fab fa-youtube"></i></a>
                        <a target="_blank" href="https://www.instagram.com/raisesmart2024/"
                            class="btn btn-light btn-sm-square rounded-circle me-3"><i class="fab fa-instagram"></i></a>
                        <a target="_blank" href="https://www.linkedin.com/company/raise-smart2024/"
                            class="btn btn-light btn-sm-square rounded-circle me-0"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-6 text-center text-lg-end">
                    <a href="#" class="btn btn-primary rounded-pill py-2 px-4">Enquiry Now</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar & Hero Start -->
    <div class="container-fluid nav-bar sticky-top px-0 px-lg-4 py-2 py-lg-0">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light">
                <a href="" class="navbar-brand p-0">
                    <!-- <h1 class="display-6 text-primary"><i class="fas fa-car-alt me-3"></i></i>Cental</h1> -->
                    <img src="{{ storage_asset('assets/images/admission/logo.png') }}" alt="Logo">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0 d-flex flex-wrap">
                        <li>
                            <a href="https://maps.app.goo.gl/SoZyrbvjApcCViu8A" target="_blank" class="me-4"><i
                                    class="fas fa-map-marker-alt text-primary me-2"></i>Find A Location</a>
                        </li>
                        <li>
                            <a href="tel:+917669109660" class="me-4"><i class="fas fa-phone-alt text-primary me-2"></i>766 910 9660</a>
                        </li>
                        <li>
                            <a href="mailto:admissions@rsmartedu.in" class="me-0"><i
                                    class="fas fa-envelope text-primary me-2"></i>admissions@rsmartedu.in</a>
                        </li>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar & Hero End -->

    <!-- Carousel Start -->
    <div class="header-carousel">
        <div id="carouselId" class="carousel slide" data-bs-ride="carousel" data-bs-interval="false">

            <div class="carousel-inner" role="listbox">
                <div class="carousel-item active">
                    <img src="{{ storage_asset('assets/images/admission/ban.png') }}" class="img-fluid w-100" alt="First slide" />
                    <div class="carousel-caption">
                        <div class="container py-4">
                            <div class="row justify-content-center align-items-center">
                                <div class="col-lg-6 d-none d-lg-flex fadeInLeft animated" data-animation="fadeInRight"
                                    data-delay="1s" style="animation-delay: 1s;">
                                    <div class="text-start">
                                        <h1 class="display-5 text-white">Experience the New Era of Experiential Learning
                                        </h1>
                                        <p>R-Smart Intellect Hub has emerged as the pinnacle of tech-focused education,
                                            offering an outcome-based space and
                                            methodology tailored for aspiring tech professionals.</p>
                                    </div>
                                </div>
                                <div class="col-lg-4 fadeInLeft animated" data-animation="fadeInLeft" data-delay="1s"
                                    style="animation-delay: 1s;">
                                    <div class="bg-secondary rounded p-8">
                                        <h4 class="text-gradient">Admissions Open <br/>2026-2027</h4>
                                        @include('partials.enquiry-form', ['idPrefix' => 'admission', 'variant' => 'dark'])
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid feature py-5">
        <div class="container py-5">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                <h1 class="display-5 text-capitalize text-gradient mb-3">Raise smart</h1>
                <p class="mb-0">
                    Cutting-edge skills, Hands-on training, and Industry connections, Ensuring they are job-ready and poised for success in the Tech World.
                </p>
            </div>
            <div class="row g-4 align-items-center">
                <div class="col-xl-5">
                    <div class="row gy-4 gx-0">
                        <div class="col-12 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <span class="fa fa-trophy fa-2x"></span>
                                </div>
                                <div class="ms-4">
                                    <h5 class="mb-3 text-gradient">Hybrid Learning Hub</h5>
                                    <p class="mb-0">HLH integrates the wisdom of top-tier universities and companies
                                        into the classroom.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 wow fadeInUp" data-wow-delay="0.3s">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <span class="fa fa-road fa-2x"></span>
                                </div>
                                <div class="ms-4">
                                    <h5 class="mb-3 text-gradient">Collaborative Learning</h5>
                                    <p class="mb-0">Classroom follows a task-based learning agenda, providing peer
                                        learning opportunities for improvement.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-xl-2 wow fadeInUp" data-wow-delay="0.2s">
                    <img src="{{ storage_asset('assets/images/admission/features-img.png') }}" class="img-fluid w-100" style="object-fit: cover;" alt="Img">
                </div>
                <div class="col-xl-5">
                    <div class="row gy-4 gx-0">
                        <div class="col-12 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="feature-item justify-content-end">
                                <div class="text-end me-4">
                                    <h5 class="mb-3 text-gradient">New-Age Specialization</h5>
                                    <p class="mb-0">To prepare students for the industry, learning is integrated with
                                        specific skill competencies, with regular monitoring.</p>
                                </div>
                                <div class="feature-icon">
                                    <span class="fa fa-tag fa-2x"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 wow fadeInUp" data-wow-delay="0.3s">
                            <div class="feature-item justify-content-end">
                                <div class="text-end me-4">
                                    <h5 class="mb-3 text-gradient">Classroom in IT Park</h5>
                                    <p class="mb-0">Working and Learning alongside Information Technology Professionals
                                        to gain top-notch skillsets</p>
                                </div>
                                <div class="feature-icon">
                                    <span class="fa fa-map-pin fa-2x"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid overflow-hidden about py-5">
        <div class="container py-5">
            <div class="row align-items-center justify-content-center">
                <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                    <div class="about-item">
                        <div class="">
                            <h1 class="display-5 text-gradient">How do
                                <span class="text-primary">we train ?</span>
                            </h1>
                        </div>
                        <div class="row g-4">
                            <div class="col-lg-6">
                                <div class="about-item-inner border p-4">
                                    <div class="about-icon mb-4">
                                        <span class="fa fa-map-marked-alt fa-2x"></span>
                                    </div>
                                    <h5 class="mb-3 text-capitalize text-gradient">Pre-Defined program journey</h5>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="about-item-inner border p-4">
                                    <div class="about-icon mb-4">
                                        <span class="fa fa-calendar-alt fa-2x"></span>
                                    </div>
                                    <h5 class="mb-3 text-capitalize text-gradient">skill oriented monthly challenge</h5>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="about-item-inner border p-4">
                                    <div class="about-icon mb-4">
                                        <span class="fa fa-user-edit fa-2x"></span>
                                    </div>
                                    <h5 class="mb-3 text-capitalize text-gradient">student-led Activities</h5>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="about-item-inner border p-4">
                                    <div class="about-icon mb-4">
                                        <span class="fa fa-file-alt fa-2x"></span>
                                    </div>
                                    <h5 class="mb-3 text-capitalize text-gradient">industrial pilot projects</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.2s">
                    <div class="about-img mt-5">
                        <div class="">
                            <img src="{{ storage_asset('assets/images/admission/about-img.jpg') }}" class="img-fluid rounded h-100 w-100" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Fact Counter -->
    <div class="container-fluid counter bg-secondary py-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="counter-item text-center">
                        <div class="counter-item-icon mx-auto">
                            <i class="fas fa-thumbs-up fa-2x"></i>
                        </div>
                        <div class="counter-counting my-3">
                            <span class="text-white fs-1 fw-bold" data-toggle="counter-up">60</span>
                            <span class="h1 fw-bold text-white">+</span>
                        </div>
                        <h3 class="text-gradient mb-0">IT Companies within the Campus</h3>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="counter-item text-center">
                        <div class="counter-item-icon mx-auto">
                            <i class="fas fa-car-alt fa-2x"></i>
                        </div>
                        <div class="counter-counting my-3">
                            <span class="text-white fs-1 fw-bold" data-toggle="counter-up">4,000</span>
                            <span class="h1 fw-bold text-white">+</span>
                        </div>
                        <h3 class="text-gradient mb-0">IT Professionals</h3>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="counter-item text-center">
                        <div class="counter-item-icon mx-auto">
                            <i class="fas fa-building fa-2x"></i>
                        </div>
                        <div class="counter-counting my-3">
                            <span class="text-white fs-1 fw-bold" data-toggle="counter-up">75</span>
                            <span class="h1 fw-bold text-white">+</span>
                        </div>
                        <h3 class="text-gradient mb-0">Startup Incubated</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Fact Counter -->

    <!-- Services Start -->
    <div class="container-fluid blog py-5">
        <div class="container py-5">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                <h1 class="display-5 text-gradient text-capitalize mb-3">R-Smart <span class="text-primary">Intellect</span></h1>
                <p class="mb-0">
                    Explore New-Age specializations, advance skills with industry-aligned development beyond classrooms.
                </p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="blog-item">
                        <div class="blog-img">
                            <img src="{{ storage_asset('assets/images/admission/arts.png') }}" class="img-fluid rounded-top w-100" alt="Image">
                        </div>
                        <div class="blog-content rounded-bottom p-4">
                            <div class="blog-date">Arts & Science</div>
                            <div class="blog-comment my-3">
                                <div class="small"><span class="fa fa-graduation-cap text-primary"></span><span
                                        class="ms-2"> +2</span>
                                </div>
                                <div class="small"><span class="fa fa-calendar-alt text-primary"></span><span
                                        class="ms-2">36 Months</span></div>
                                <div class="small"><span class="fa fa-university text-primary"></span><span
                                        class="ms-2">Bharathiar University</span></div>
                            </div>
                            <a href="#" class="h5 d-block mb-3 text-dark">Master New-Age Skills Beyond the Classroom</a>
                            <p class="mb-3 text-justify">
                                Step into the future with industry-aligned specializations designed to elevate your career. Learn directly from the leaders—CEOs, CXOs, and CTOs—through hands-on skill development and leadership insights.
                            </p>
                            <a href="#" class="text-primary">Apply Now  <i class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="blog-item">
                        <div class="blog-img">
                            <img src="{{ storage_asset('assets/images/admission/IT-park.png') }}" class="img-fluid rounded-top w-100" alt="Image">
                        </div>
                        <div class="blog-content rounded-bottom p-4">
                            <div class="blog-date">Engineering</div>
                            <div class="blog-comment my-3">
                                <div class="small"><span class="fa fa-graduation-cap text-primary"></span><span class="ms-2">
                                        +2</span>
                                </div>
                                <div class="small"><span class="fa fa-calendar-alt text-primary"></span><span class="ms-2">48 Months</span>
                                </div>
                                <div class="small"><span class="fa fa-university text-primary"></span><span class="ms-2">Anna
                                        University</span></div>
                            </div>
                            <a href="#" class="h5 d-block mb-3 text-dark">Excel with Global Expertise & Leadership Insights</a>
                            <p class="mb-3 text-justify">Achieve engineering excellence through skill-based competency goals, global internships, and transformative sessions with top leaders—CEOs, CXOs, and CTOs. Build a career that innovates and inspires.</p>
                            <a href="#" class="text-primary">Apply Now <i class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="blog-item">
                        <div class="blog-img">
                            <img src="{{ storage_asset('assets/images/admission/engg.png') }}" class="img-fluid rounded-top w-100" alt="Image">
                        </div>
                        <div class="blog-content rounded-bottom p-4">
                            <div class="blog-date">Management</div>
                            <div class="blog-comment my-3">
                                <div class="small"><span class="fa fa-graduation-cap text-primary"></span><span class="ms-2">
                                        UG</span>
                                </div>
                                <div class="small"><span class="fa fa-calendar-alt text-primary"></span><span class="ms-2">24 Months</span>
                                </div>
                                <div class="small"><span class="fa fa-university text-primary"></span><span class="ms-2">Anna/Bharathiar University
                                        </span></div>
                            </div>
                            <a href="#" class="h5 d-block mb-3 text-dark">Goodbye Classroom, Hello Real-World Expertise</a>
                            <p class="mb-3 text-justify">
                                Transform your MBA journey with global immersion through internships, and work & learn directly from industry leaders—CEOs, CXOs, and experts—from day one. Build practical skills for tomorrow's leadership.
                            </p>
                            <a href="#" class="text-primary">Apply Now <i class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Services End -->

    <!-- Car categories Start -->
    <div class="container-fluid categories pb-5 py-5">
        <div class="container pb-5">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                <h1 class="display-5 text-capitalize mb-3 text-gradient">Arts <span class="text-primary">& </span> Science</h1>
                <p>
                    Transform education with experiential learning, bridging theory and practice. Immerse students in real-world scenarios, fostering critical thinking and lifelong skills for a dynamic and engaging educational journey.
                </p>
            </div>

            <div class="categories-carousel owl-carousel wow fadeInUp" data-wow-delay="0.1s">
                <div class="categories-item p-4">
                    <div class="categories-item-inner">
                        <div class="categories-img rounded-top">
                            <img src="{{ storage_asset('assets/images/admission/BC-Sample.jpg') }}" class="img-fluid w-100 rounded-top" alt="">
                        </div>
                        <div class="categories-content rounded-bottom p-4">
                          
                            <div class="mb-4">
                                <h4 class="bg-dark text-gradient rounded-pill py-2 px-4 mb-0">
                                    Computer Sci. With AI Certification By Intel
                                </h4>
                            </div>
                            <p class="text-justify">
                                Prepares for roles in software development, systems management, DB administration, & IT consultancy in tech-driven industries.
                            </p>
                            
                            <a href="#" class="btn btn-primary rounded-pill d-flex justify-content-center py-3">
                                Apply Now
                            </a>
                        </div>
                    </div>
                </div>
                <div class="categories-item p-4">
                    <div class="categories-item-inner">
                        <div class="categories-img rounded-top">
                            <img src="{{ storage_asset('assets/images/admission/CSE-sample.jpg') }}" class="img-fluid w-100 rounded-top" alt="">
                        </div>
                        <div class="categories-content rounded-bottom p-4">
                    
                            <div class="mb-4">
                                <h4 class="bg-dark text-gradient rounded-pill p-2 mb-0">
                                    Computer Sci. (AIDS)
                                </h4>
                            </div>
                            <p class="text-justify">
                                Specialized roles in AI and Data Science include ML engineers, data analysts, and AI researchers for innovative industries.
                            </p>
                    
                            <a href="#" class="btn btn-primary rounded-pill d-flex justify-content-center py-3">
                                Apply Now
                            </a>
                        </div>
                    </div>
                </div>
                <div class="categories-item p-4">
                    <div class="categories-item-inner">
                        <div class="categories-img rounded-top">
                            <img src="{{ storage_asset('assets/images/admission/CyberSecurity-Sample.jpg') }}" class="img-fluid w-100 rounded-top" alt="">
                        </div>
                        <div class="categories-content rounded-bottom p-4">
                
                            <div class="mb-4">
                                <h4 class="bg-dark text-gradient rounded-pill p-2 mb-0">
                                    Computer Science With Cybersecurity
                                </h4>
                            </div>
                            <p class="text-justify">
                                Equips for positions like cybersecurity analyst, ethical hacker, & information security manager, safeguarding digital assets.
                            </p>
                
                            <a href="#" class="btn btn-primary rounded-pill d-flex justify-content-center py-3">
                                Apply Now
                            </a>
                        </div>
                    </div>
                </div>
                <div class="categories-item p-4">
                    <div class="categories-item-inner">
                        <div class="categories-img rounded-top">
                            <img src="{{ storage_asset('assets/images/admission/IT-Sample.jpg') }}" class="img-fluid w-100 rounded-top" alt="">
                        </div>
                        <div class="categories-content rounded-bottom p-4">
                
                            <div class="mb-4">
                                <h4 class="bg-dark text-gradient rounded-pill p-2 mb-0">
                                    Info. Technology With Specialization Of Data Science
                                </h4>
                            </div>
                            <p class="text-justify">
                                Leads to careers as cloud architects, IT security consultants, and infrastructure managers, focusing on cloud services.
                            </p>
                
                            <a href="#" class="btn btn-primary rounded-pill d-flex justify-content-center py-3">
                                Apply Now
                            </a>
                        </div>
                    </div>
                </div>
                <div class="categories-item p-4">
                    <div class="categories-item-inner">
                        <div class="categories-img rounded-top">
                            <img src="{{ storage_asset('assets/images/admission/AI-Sample.jpg') }}" class="img-fluid w-100 rounded-top" alt="">
                        </div>
                        <div class="categories-content rounded-bottom p-4">
                
                            <div class="mb-4">
                                <h4 class="bg-dark text-gradient rounded-pill p-2 mb-0">
                                    Computer Science (Artificial Intelligence)
                                </h4>
                            </div>
                            <p class="text-justify">
                            Focuses on roles in Artificial Intelligence engineering, robotics, natural language processing, and predictive analytics.
                            </p>
                
                            <a href="#" class="btn btn-primary rounded-pill d-flex justify-content-center py-3">
                                Apply Now
                            </a>
                        </div>
                    </div>
                </div>
                <div class="categories-item p-4">
                    <div class="categories-item-inner">
                        <div class="categories-img rounded-top">
                            <img src="{{ storage_asset('assets/images/admission/DS-Sample.jpg') }}" class="img-fluid w-100 rounded-top" alt="">
                        </div>
                        <div class="categories-content rounded-bottom p-4">
                
                            <div class="mb-4">
                                <h4 class="bg-dark text-gradient rounded-pill p-2 mb-0">
                                    Computer Science (Data Science)
                                </h4>
                            </div>
                            <p class="text-justify">
                                Offers opportunities as data architects, analytics consultants, and visualization specialists in the data-driven domain.
                            </p>
                
                            <a href="#" class="btn btn-primary rounded-pill d-flex justify-content-center py-3">
                                Apply Now
                            </a>
                        </div>
                    </div>
                </div>
                <div class="categories-item p-4">
                    <div class="categories-item-inner">
                        <div class="categories-img rounded-top">
                            <img src="{{ storage_asset('assets/images/admission/DS&A-sample.jpg') }}" class="img-fluid w-100 rounded-top" alt="">
                        </div>
                        <div class="categories-content rounded-bottom p-4">
                
                            <div class="mb-4">
                                <h4 class="bg-dark text-gradient rounded-pill p-2 mb-0">
                                    Data Science and Analytics
                                </h4>
                            </div>
                            <p class="text-justify">
                            Trains for careers as data scientists, business analysts, and big data engineers in analytics and tech-focused enterprises.
                            </p>
                
                            <a href="#" class="btn btn-primary rounded-pill d-flex justify-content-center py-3">
                                Apply Now
                            </a>
                        </div>
                    </div>
                </div>
                <!-- <div class="categories-item p-4">
                    <div class="categories-item-inner">
                        <div class="categories-img rounded-top">
                            <img src="{{ storage_asset('assets/images/admission/IT-Sample.jpg') }}" class="img-fluid w-100 rounded-top" alt="">
                        </div>
                        <div class="categories-content rounded-bottom p-4">
                    
                            <div class="mb-4">
                                <h4 class="bg-dark text-gradient rounded-pill p-2 mb-0">
                                    Information Technology
                                </h4>
                            </div>
                            <p class="text-justify">
                                Opens careers in network administration, IT support, web development, and IT project management across diverse sectors.
                            </p>
                    
                            <a href="#" class="btn btn-primary rounded-pill d-flex justify-content-center py-3">
                                Apply Now
                            </a>
                        </div>
                    </div>
                </div> -->
                <!-- <div class="categories-item p-4">
                    <div class="categories-item-inner">
                        <div class="categories-img rounded-top">
                            <img src="{{ storage_asset('assets/images/admission/DS&A-sample.jpg') }}" class="img-fluid w-100 rounded-top" alt="">
                        </div>
                        <div class="categories-content rounded-bottom p-4">
                
                            <div class="mb-4">
                                <h4 class="bg-dark text-gradient rounded-pill p-2 mb-0">
                                    Data Science and Analytics
                                </h4>
                            </div>
                            <p class="text-justify">
                            Trains for careers as data scientists, business analysts, and big data engineers in analytics and tech-focused enterprises.
                            </p>
                
                            <a href="#" class="btn btn-primary rounded-pill d-flex justify-content-center py-3">
                                Apply Now
                            </a>
                        </div>
                    </div>
                </div> -->
                <!-- <div class="categories-item p-4">
                    <div class="categories-item-inner">
                        <div class="categories-img rounded-top">
                            <img src="{{ storage_asset('assets/images/admission/AIDS-Sample.jpg') }}" class="img-fluid w-100 rounded-top" alt="">
                        </div>
                        <div class="categories-content rounded-bottom p-4">
                
                            <div class="mb-4">
                                <h4 class="bg-dark text-gradient rounded-pill p-2 mb-0">
                                    Computer Tech. (Blockchain & Distributed Computing)
                                </h4>
                            </div>
                            <p class="text-justify">
                                Provides expertise for roles in blockchain development, distributed computing architecture, and cryptocurrency solutions.
                            </p>
                
                            <a href="#" class="btn btn-primary rounded-pill d-flex justify-content-center py-3">
                                Apply Now
                            </a>
                        </div>
                    </div>
                </div> -->
                <!-- <div class="categories-item p-4">
                    <div class="categories-item-inner">
                        <div class="categories-img rounded-top">
                            <img src="{{ storage_asset('assets/images/admission/DS-Sample.jpg') }}" class="img-fluid w-100 rounded-top" alt="">
                        </div>
                        <div class="categories-content rounded-bottom p-4">
                
                            <div class="mb-4">
                                <h4 class="bg-dark text-gradient rounded-pill p-2 mb-0">
                                    Computer Sci. (Cloud Tech. & Info. Security)
                                </h4>
                            </div>
                            <p class="text-justify">
                                Leads to careers as cloud architects, IT security consultants, and infrastructure managers, focusing on
                                cloud services.
                            </p>
                
                            <a href="#" class="btn btn-primary rounded-pill d-flex justify-content-center py-3">
                                Apply Now
                            </a>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
    </div>
    <!-- Car categories End -->

    <!-- Car Steps Start -->
    <div class="container-fluid steps py-5">
        <div class="container py-5">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                <h1 class="display-5 text-capitalize text-gradient mb-3">Intellect<span class="text-primary"> Engineering</span>
                </h1>
                <p class="mb-0 text-white">
                    Pursue mastery through skill-based goals, complemented by a global immersion internship experience.
                </p>
            </div>
            <div class="categories-carousel owl-carousel wow fadeInUp" data-wow-delay="0.1s">
                <div class="categories-item p-2">
                    <div class="categories-item-inner">
                        <div class="steps-item p-4 mb-4">
                            <h4 class="text-gradient">B.E. Computer Science & Engineering</h4>
                            <p class="mb-0 text-justify">
                                Graduates can work as software developers, system architects, database administrators, IT consultants, and project managers. They are also eligible for roles in research and development, cloud computing, and application design.
                            </p>
                            <div class="setps-number">01.</div>
                        </div>
                    </div>
                </div>
                <div class="categories-item p-2">
                    <div class="categories-item-inner">
                        <div class="steps-item p-4 mb-4">
                            <h4 class="text-gradient">B.E. Computer Science & Engineering (Cybersecurity)</h4>
                            <p class="mb-0 text-justify">
                                Cybersecurity professionals are in demand for roles like cybersecurity analyst, ethical hacker, risk manager, cryptographer, and incident responder. They ensure the safety of IT infrastructure and protect organizations from cyber
                                threats.
                            </p>
                            <div class="setps-number">02.</div>
                        </div>
                    </div>
                </div>
                <div class="categories-item p-2">
                    <div class="categories-item-inner">
                        <div class="steps-item p-4 mb-4">
                            <h4 class="text-gradient">B.Tech. Artificial Intelligence & Data Science</h4>
                            <p class="mb-0 text-justify">
                                This program opens doors to careers in AI development, data analytics, machine learning engineering, predictive modeling, and big data analysis. Graduates work in industries like healthcare, finance, and robotics. 
                            </p>
                            <div class="setps-number">03.</div>
                        </div>
                    </div>
                </div>
                <div class="categories-item p-2">
                    <div class="categories-item-inner">
                        <div class="steps-item p-4 mb-4">
                            <h4 class="text-gradient">B.E Computer Science & Engineering (AI&ML)</h4>
                            <p class="mb-0 text-justify">
                                Graduates specialize in machine learning, AI development, robotics, automation, and natural language processing. They can work as ML engineers, AI specialists, or algorithm designers, contributing to cutting-edge innovations.
                            </p>
                            <div class="setps-number">04.</div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    <!-- Car Steps End -->

    <!-- Blog Start -->
    <div class="container-fluid blog py-5">
        <div class="container">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                <h1 class="display-5 text-capitalize text-gradient mb-3">Intellect<span class="text-primary"> Management</span></h1>
                <p class="mb-0">
                    An MBA in Management offers diverse career opportunities, leadership roles, global exposure, and entrepreneurial skills, fostering strategic thinking, networking, and specialization, ensuring career advancement, job security, and success in dynamic industries.
                </p>
            </div>
        </div>
    </div>
    <!-- Blog End -->

    <!-- Banner Start -->
    <div class="container-fluid banner pb-5 wow zoomInDown" data-wow-delay="0.1s">
        <div class="container pb-5">
            <div class="banner-item rounded">
                <img src="{{ storage_asset('assets/images/admission/ban.png') }}" class="img-fluid rounded w-100" alt="">
                <div class="banner-content">
                    <h2 class="text-white">Enhance Your Career</h2>
                    <h1 class="text-gradient">Interested in MBA?</h1>
                    <p class="text-white">Unlock your potential with an MBA. Connect with us today!</p>
                    <div class="banner-btn">
                        <a href="#" class="btn btn-primary rounded-pill py-3 px-4 px-md-5 ms-2">
                            Apply Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Banner End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-primary btn-lg-square rounded-circle back-to-top"><i class="fa fa-arrow-up"></i></a>

    <div class="container-fluid topbar bg-secondary d-none d-xl-block w-100">
        <div class="container">
            <div class="row gx-0 align-items-center" style="height: 45px;">
                <div class="col-lg-12 text-center text-lg-start mb-lg-0">
                    <div class="text-gradient text-center">
                        Copyright © 2025 Raise Smart. All rights reserved.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="{{ asset('vendor/jquery/jquery-3.6.4.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/admission/wow/wow.min.js') }}"></script>
    <script src="{{ asset('vendor/admission/easing/easing.min.js') }}"></script>
    <script src="{{ asset('vendor/admission/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('vendor/admission/counterup/counterup.min.js') }}"></script>
    <script src="{{ asset('vendor/admission/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('js/admission/main.js') }}"></script>
@endsection
