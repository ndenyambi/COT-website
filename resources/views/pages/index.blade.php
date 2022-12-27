@extends('layouts.app')

@section('content')
    <!-- Hero section -->
    <div id="hero" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-pause="false">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#hero" data-bs-slide-to="0" class="active" aria-current="true"
                aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#hero" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#hero" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active" data-bs-interval="5000">
                <img src="/storage/img/hero-1.jpeg" class="d-block w-100" alt="{{ config('app.name') }}">
                <div class="carousel-caption">
                    <div class="row">
                        <div class="col-lg-9 order-2 order-lg-1">
                            <h5>college of technology,
                                <br> university of buea
                            </h5>
                            <p>Train locally, qualify globally</p>
                            <a href="{{ route('about') }}" class="btn btn-lg btn-cot px-5 text-capitalize">about us</a>
                        </div>
                        <div class="col-lg-3 order-1 order-lg-2">
                            <img src="/storage/img/cot.png" alt="{{ config('app.name') }}" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item" data-bs-interval="5000">
                <img src="/storage/img/hero-2.png" class="d-block w-100" alt="{{ config('app.name') }}">
                <div class="carousel-caption">
                    <div class="row">
                        <div class="col-lg-9 order-2 order-lg-1">
                            <h5>college of technology,
                                <br> university of buea
                            </h5>
                            <p>Train locally, qualify globally</p>
                            <a href="{{ route('about') }}" class="btn btn-lg btn-cot px-5 text-capitalize">about us</a>
                        </div>
                        <div class="col-lg-3 order-1 order-lg-2">
                            <img src="/storage/img/cot.png" alt="{{ config('app.name') }}" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item" data-bs-interval="5000">
                <img src="/storage/img/hero-3.jpg" class="d-block w-100" alt="{{ config('app.name') }}">
                <div class="carousel-caption">
                    <div class="row">
                        <div class="col-lg-9 order-2 order-lg-1">
                            <h5>college of technology,
                                <br> university of buea
                            </h5>
                            <p>Train locally, qualify globally</p>
                            <a href="{{ route('about') }}" class="btn btn-lg btn-cot px-5 text-capitalize">about us</a>
                        </div>
                        <div class="col-lg-3 order-1 order-lg-2">
                            <img src="/storage/img/cot.png" alt="{{ config('app.name') }}" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End of hero section -->

    <!-- About us -->
    <section id="about" class="my-5">
        <div class="container">
            <div class="row">
                <div class="section-title d-lg-none">
                    <h1>About us</h1>
                </div>
                <div class="col-lg-6 mb-3">
                    <img src="/storage/img/hero-1.jpeg" alt="" class="img-fluid w-100 h-100">
                </div>
                <div class="col-lg-6 mb-3">
                    <div class="section-title d-none d-lg-block">
                        <h1>About us</h1>
                    </div>
                    <p>
                        We nurture, train, and bring up engineers and experts that are skilled and ready for the global
                        workspace. </p>
                    <p>
                        College started operating fully in 2012 even though it was created in January 1993. It started
                        with two Departments, Electrical and Electronic Engineering and Computer Engineering but
                        presently has three departments with the most recent being Mechanical
                        Engineering... </p>
                    <a href="{{ route('about') }}" class="btn btn-cot btn-lg px-4">Learn More</a>
                </div>
            </div>
        </div>
    </section>
    <!-- End of about us -->

    <!-- Our programmes -->
    <section class="my-5" id="programmes">
        <div class="container">
            <div class="section-title">
                <h1>our programmes</h1>
            </div>
            <div class="row">
                <div class="col-lg-4 mb-3">
                    <div class="card shadow-lg h-100">
                        <div class="card-header text-center">
                            <div class="icon">
                                <i class="fas fa-4x fa-graduation-cap"></i>
                            </div>
                            <h4>under graduate</h4>
                        </div>
                        <div class="card-body text-capitalize">
                            <ul class="list-group list-group-flush">
                                <a href="tech.html" class="list-group-item list-group-item-action">B-Tech (Computer
                                    Engineering)</a>
                                <a href="tech.html" class="list-group-item list-group-item-action">B-Tech (Electrical
                                    Engineering)</a>
                                <a href="tech.html" class="list-group-item list-group-item-action">B-Tech (Mechanical
                                    Engineering)</a>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="card shadow-lg h-100">
                        <div class="card-header text-center">
                            <div class="icon">
                                <i class="fas fa-4x fa-certificate"></i>
                            </div>
                            <h4>post graduate</h4>
                        </div>
                        <div class="card-body text-capitalize">
                            <ul class="list-group list-group-flush">
                                <a href="tech.html" class="list-group-item list-group-item-action">M-Tech (Computer
                                    Engineering)</a>
                                <a href="tech.html" class="list-group-item list-group-item-action">M-Tech (Electrical
                                    Engineering)</a>
                                <a href="tech.html" class="list-group-item list-group-item-action">M-Tech (Mechanical
                                    Engineering)</a>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="card shadow-lg h-100">
                        <div class="card-header text-center">
                            <div class="icon">
                                <i class="fas fa-4x fa-disease"></i>
                            </div>
                            <h4>continuous training</h4>
                        </div>
                        <div class="card-body text-capitalize">
                            <ul class="list-group list-group-flush">
                                <a href="tech.html" class="list-group-item list-group-item-action">higher national
                                    diploma (HND)</a>
                                <a href="tech.html" class="list-group-item list-group-item-action">TWCET</a>
                                <a href="tech.html" class="list-group-item list-group-item-action">CISCO</a>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End of our programmes -->

    <!-- A word from the director -->
    <section id="about" class="my-5">
        <div class="container">
            <div class="row">
                <div class="section-title d-lg-none">
                    <h1>a word from the director</h1>
                </div>
                <div class="col-lg-6 order-2 order-lg-1">
                    <div class="section-title d-none d-lg-block">
                        <h1>a word from the director</h1>
                    </div>
                    <p>
                        Thank you for considering College of Technology University of Buea. At the College, we are
                        dedicated to providing high-quality education, as we TRAIN LOCALLY AND QUALIFY GLOBALLY. With a
                        vision of providing both full and part-time programs in all engineering
                        disciplines, our courses are designed to train highly competent Senior Level Technicians
                        proficient in scientific research, leadership, and teamwork. </p>
                    <p>
                        Providing hands-on training enables every student to immediately gain problem-solving skills
                        thereby being a self-sustainable expert that can provide innovative solutions in both the
                        professional and industrial sector.
                    </p>
                    <p>
                        We are here to support you every step of the way because your success is central to our mission.
                        We look forward to welcoming you to the College of Technology. Our website will provide all the
                        info needed.
                    </p>
                    <figcaption class="blockquote-footer">
                        <cite title="Director of COT Buea">Dr. Michael Ekonde Sone, Ph.D.</cite>
                    </figcaption>
                </div>
                <div class="col-lg-6 order-1 order-lg-2 mb-3">
                    <img src="/storage/img/director.jpg" alt="" class="img-fluid w-100 h-100">
                </div>
            </div>
        </div>
    </section>
    <!-- End of a word from the director -->

    <!-- Why COT -->
    <section class="my-5 why-cot" id="programmes">
        <div class="container">
            <div class="section-title">
                <h1>why COT Buea?</h1>
            </div>
            <div class="row">
                <div class="col-lg-4 mb-3">
                    <div class="card shadow-lg h-100">
                        <div class="card-header text-center">
                            <div class="icon">
                                <i class="fas fa-4x fa-cubes"></i>
                            </div>
                            <h4>Technology</h4>
                        </div>
                        <div class="card-body">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Veritatis repellat nostrum iste
                            magni non id!
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="card shadow-lg h-100">
                        <div class="card-header text-center">
                            <div class="icon">
                                <i class="fas fa-4x fa-cubes"></i>
                            </div>
                            <h4>Technology</h4>
                        </div>
                        <div class="card-body">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Veritatis repellat nostrum iste
                            magni non id!
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="card shadow-lg h-100">
                        <div class="card-header text-center">
                            <div class="icon">
                                <i class="fas fa-4x fa-cubes"></i>
                            </div>
                            <h4>Technology</h4>
                        </div>
                        <div class="card-body">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Veritatis repellat nostrum iste
                            magni non id!
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End of why COT -->

    <!-- Our staffs -->
    <section id="staffs" class="my-5 py-5">
        <div class="container">
            <div class="section-title">
                <h1>our staffs</h1>
            </div>
            <div class="row">
                <div class="col-sm-6 col-lg-3 mb-3">
                    <div class="member">
                        <img src="/storage/img/director.png" alt="Staff" class="img-fluid">
                        <div class="info p-2">
                            <h5><a href="staff.html">Dr. Michael Ekone</a></h5>
                            <p>Director</p>
                            <div class="icons d-flex justify-content-around">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3 mb-3">
                    <div class="member">
                        <img src="/storage/img/tchapga.png" alt="Staff" class="img-fluid">
                        <div class="info p-2">
                            <h5><a href="staff.html">Dr. Michael Ekone</a></h5>
                            <p>Director</p>
                            <div class="icons d-flex justify-content-around">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3 mb-3">
                    <div class="member">
                        <img src="/storage/img/tchagna.png" alt="Staff" class="img-fluid">
                        <div class="info p-2">
                            <h5><a href="staff.html">Dr. Michael Ekone</a></h5>
                            <p>Director</p>
                            <div class="icons d-flex justify-content-around">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3 mb-3">
                    <div class="member">
                        <img src="/storage/img/megam.png" alt="Staff" class="img-fluid">
                        <div class="info p-2">
                            <h5><a href="staff.html">Dr. Michael Ekone</a></h5>
                            <p>Director</p>
                            <div class="icons d-flex justify-content-around">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End of our staffs -->

    @if ($faqs->count() > 0)
        <!-- FAQ -->
        <section id="faq" class="my-5">
            <div class="container">
                <div class="section-title">
                    <h1>frequently asked questions</h1>
                </div>
                <div class="accordion" id="faq-accordion">
                    @foreach ($faqs as $id => $faq)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq-heading-{{ $faq->id }}">
                                <button class="accordion-button text-capitalize" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse-{{ $faq->id }}" aria-expanded="true"
                                    aria-controls="collapse-{{ $faq->id }}">
                                    {{ $faq->title }}
                                </button>
                            </h2>
                            <div id="collapse-{{ $faq->id }}"
                                class="accordion-collapse collapse {{ $id == 0 ? 'show' : '' }}"
                                aria-labelledby="faq-heading-{{ $faq->id }}" data-bs-parent="#faq-accordion">
                                <div class="accordion-body">{{ $faq->description }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- End of FAQ -->
    @endif

    @if ($testimonials->count() > 0)
        <!-- Testimonials -->
        <section id="testimonials" class="my-5">
            <div id="test-slider" class="carousel slide" data-bs-ride="carousel" data-bs-pause="false">
                <div class="carousel-indicators">
                    @foreach ($testimonials as $id => $test)
                        <button type="button" data-bs-target="#test-slider" data-bs-slide-to="{{ $id }}"
                            class="{{ $id == 0 ? 'active' : '' }}" aria-label="Slide {{ ++$id }}"></button>
                    @endforeach
                </div>
                <div class="carousel-inner">
                    @foreach ($testimonials as $id => $test)
                        <div class="carousel-item {{ $id == 0 ? 'active' : '' }}" data-bs-interval="5000">
                            <img src="/storage/img/testimonials-bg.jpg" class="d-block w-100 test-bg-img"
                                alt="{{ config('app.name') }}">
                            <div class="carousel-caption">
                                <img src="/storage/{{ $test->photo }}" alt="{{ config('app.name') }}"
                                    class="test-profile">
                                <h5 class="text-capitalize">{{ $test->name }}</h5>
                                <p>{{ $test->description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- End of testimonials -->
    @endif
@endsection
