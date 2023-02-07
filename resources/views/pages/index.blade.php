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
            @foreach ([1, 2, 3] as $n)
                <div class="carousel-item {{ $n == 1 ? 'active' : '' }}" data-bs-interval="5000">
                    <img src="/storage/img/hero-{{ $n }}.jpg" class="d-block w-100 bac-img"
                        alt="{{ config('app.name') }}">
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
                                <img src="/storage/img/cot.png" alt="{{ config('app.name') }}" class="img-fluid hero-logo">
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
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
                    <img src="/storage/img/hero-1.jpg" alt="" class="img-fluid w-100 h-100">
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
                                <i class="fab fa-4x fa-creative-commons-nc-jp"></i>
                            </div>
                            <h4>undergraduate</h4>
                        </div>
                        <div class="card-body text-capitalize">
                            <ul class="list-group list-group-flush text-center">
                                @foreach ($dept_data as $key => $value)
                                    <a href="{{ route('departmental-programs', ['dept' => $key, 'option' => $value, 'type' => 'undergraduate']) }}"
                                        class="list-group-item list-group-item-action">B-Tech
                                        ({{ $key }} Engineering)
                                    </a>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="card shadow-lg h-100">
                        <div class="card-header text-center">
                            <div class="icon">
                                <i class="fab fa-4x fa-creative-commons-nc"></i>
                            </div>
                            <h4>postgraduate</h4>
                        </div>
                        <div class="card-body text-capitalize">
                            <ul class="list-group list-group-flush text-center">
                                @foreach ($dept_data as $key => $value)
                                    <a href="{{ route('departmental-programs', ['dept' => $key, 'option' => $value, 'type' => 'postgraduate']) }}"
                                        class="list-group-item list-group-item-action">M-Tech
                                        ({{ $key }} Engineering)
                                    </a>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="card shadow-lg h-100">
                        <div class="card-header text-center">
                            <div class="icon">
                                <i class="fab fa-4x fa-creative-commons-nc-eu"></i>
                            </div>
                            <h4>continuous training</h4>
                        </div>
                        <div class="card-body text-capitalize">
                            <ul class="list-group list-group-flush text-center">
                                @foreach ($cont_data as $item)
                                    <a href="{{ route('continuous-training', ['option' => $item]) }}"
                                        class="list-group-item text-uppercase list-group-item-action">{{ $item }}</a>
                                @endforeach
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
                                <i class="fab fa-4x fa-hire-a-helper"></i>
                            </div>
                            <h4>employability</h4>
                        </div>
                        <div class="card-body">
                            In COT, we practise all the skills that will be vital both in the
                            workplace and in everyday life. The logical thinking, objectivity and decision-making you will
                            develop are key in engineering jobs, as well as being transferrable skills for other careers.
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="card shadow-lg h-100">
                        <div class="card-header text-center">
                            <div class="icon">
                                <i class="fas fa-4x fa-globe"></i>
                            </div>
                            <h4>opportunities</h4>
                        </div>
                        <div class="card-body">
                            Technologists are needed in every country in the world. They design and implement solutions to
                            everyday problems such as access to water and electricity, safe transport and medicine — things
                            that are needed everywhere. This means you will have opportunities to travel and work in other
                            countries, enjoying all the experiences that come with it.
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="card shadow-lg h-100">
                        <div class="card-header text-center">
                            <div class="icon">
                                <i class="fab fa-4x fa-connectdevelop"></i>
                            </div>
                            <h4>development</h4>
                        </div>
                        <div class="card-body">
                            COT trains engineers to contribute to the society in a unique way, by helping to invent and
                            develop
                            infrastructure that improves people's lives. From medical engineering to civil engineering, what
                            you do at work will make an impact that you can be proud of.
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

            {{-- For sm to xxl screens --}}
            <div id="staff-slider-sm" class="carousel slide d-none d-sm-block carousel-fade" data-bs-ride="carousel"
                data-bs-pause="false">
                <div class="carousel-inner">
                    @foreach ($staffs_lg as $id => $item)
                        <div class="carousel-item {{ $id == 0 ? 'active' : '' }}" data-bs-interval="5000">
                            <div class="row">
                                @foreach ($item as $staff)
                                    <div class="col-sm-6 col-lg-3 mb-3">
                                        <div class="member">
                                            <img src="/storage/{{ $staff->photo }}" alt="{{ $staff->name }}"
                                                class="img-fluid">
                                            <div class="info p-2">
                                                <h5>
                                                    <a
                                                        href="{{ route('staff', ['name' => str_replace(' ', '-', $staff->name)]) }}">
                                                        {{ $staff->name }}
                                                    </a>
                                                </h5>
                                                <p>{{ $staff->post }}</p>
                                                <div class="icons d-flex justify-content-around">
                                                    <a href="{{ $staff->facebook }}" target="_blank"><i
                                                            class="fab fa-facebook-f"></i></a>
                                                    <a href="{{ $staff->twitter }}" target="_blank"><i
                                                            class="fab fa-twitter"></i></a>
                                                    <a href="{{ $staff->linkedin }}" target="_blank"><i
                                                            class="fab fa-linkedin-in"></i></a>
                                                    <a href="{{ $staff->instagram }}" target="_blank"><i
                                                            class="fab fa-instagram"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            {{-- End of sm to xxl screens --}}

            {{-- For Mobile screens --}}
            <div id="staff-slider-xs" class="carousel slide d-sm-none carousel-fade" data-bs-ride="carousel"
                data-bs-pause="false">
                <div class="carousel-inner">

                    @foreach ($staffs as $id => $staff)
                        <div class="carousel-item {{ $id == 0 ? 'active' : '' }}" data-bs-interval="5000">
                            <div class="member">
                                <img src="/storage/{{ $staff->photo }}" alt="{{ $staff->name }}" class="img-fluid">
                                <div class="info p-2">
                                    <h5>
                                        <a href="{{ route('staff', ['name' => str_replace(' ', '-', $staff->name)]) }}">
                                            {{ $staff->name }}
                                        </a>
                                    </h5>
                                    <p>{{ $staff->post }}</p>
                                    <div class="icons d-flex justify-content-around">
                                        <a href="{{ $staff->facebook }}" target="_blank"><i
                                                class="fab fa-facebook-f"></i></a>
                                        <a href="{{ $staff->twitter }}" target="_blank"><i
                                                class="fab fa-twitter"></i></a>
                                        <a href="{{ $staff->linkedin }}" target="_blank"><i
                                                class="fab fa-linkedin-in"></i></a>
                                        <a href="{{ $staff->instagram }}" target="_blank"><i
                                                class="fab fa-instagram"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
            {{-- End mobile screens --}}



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
                        <div class="carousel-item {{ $id == 0 ? 'active' : '' }}" data-bs-interval="10000">
                            <img src="/storage/img/testimonials-bg.jpg" class="d-block w-100 test-bg-img"
                                alt="{{ config('app.name') }}">
                            <div class="carousel-caption">
                                <img src="/storage/{{ $test->photo }}" alt="{{ config('app.name') }}"
                                    class="test-profile">
                                <h5 class="text-capitalize">{{ $test->name }}</h5>
                                <p class="review">{{ $test->description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- End of testimonials -->
    @endif

    {{-- Developers' section --}}
    <section id="developers" class="developers my-5">
        <div class="container">
            <div class="section-title text-center">
                <h1>developers</h1>
            </div>
            <div id="dev-slider" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-pause="false">
                <div class="carousel-inner">
                    @foreach ($developers as $id => $developer)
                        <div class="carousel-item {{ $id == 0 ? 'active' : '' }}" data-bs-interval="10000">
                            <div class="row">
                                <div class="col-sm-8 offset-sm-2 col-md-8 offset-md-2 col-lg-6 offset-lg-3">
                                    <div class="card shadow-lg">
                                        <img src="/storage/{{ $developer->photo }}" alt="{{ $developer->name }}"
                                            class="card-img-top">
                                        <div class="dev-info">
                                            <div>
                                                <p>{{ $developer->description }}</p>
                                                <div class="dev-icons">
                                                    <a href="{{ $developer->github ?? '#' }}" target="_blank"><i
                                                            class="fab fa-github"></i></a>
                                                    <a href="{{ $developer->linkedin ?? '#' }}" target="_blank"><i
                                                            class="fab fa-linkedin-in"></i></a>
                                                    <a href="mailto:{{ $developer->email }}"><i
                                                            class="fas fa-envelope"></i></a>
                                                    <a href="{{ $developer->whatsapp ?? '#' }}" target="_blank"><i
                                                            class="fab fa-whatsapp"></i></a>
                                                </div>
                                                <div class="dev-sub">
                                                    <div><i class="fas fa-envelope"></i> {{ $developer->email }}</div>
                                                    <div><i class="fab fa-whatsapp"></i> {{ $developer->whatsapp_num }}
                                                    </div>
                                                    <div><i class="fas fa-phone-alt"></i> {{ $developer->phone }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="card-title">{{ $developer->name }}</div>
                                            <p>{{ $developer->slogan }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button class="carousel-control-prev d-none d-sm-block" type="button" data-bs-target="#dev-slider"
                    data-bs-slide="prev">
                    <div><i class="fas fa-less-than"></i></div>
                </button>
                <button class="carousel-control-next d-none d-sm-block" type="button" data-bs-target="#dev-slider"
                    data-bs-slide="next">
                    <div><i class="fas fa-greater-than"></i></div>
                </button>
            </div>
    </section>
    {{-- End of developers' section --}}
@endsection
