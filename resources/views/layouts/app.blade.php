<!DOCTYPE html>
<html lang="en">

<head>
    @include('components.meta')
    <link rel="stylesheet" href="/css/bootstrap.css">
    <link rel="stylesheet" href="/css/style.css">
    @include('components.favicons')
</head>

<body>
    <?php
    $dept_data = [
        'computer' => 'software',
        'electrical' => 'telecommunication',
        'mechanical' => 'mechatronics',
    ];
    
    $cont_data = ['hnd', 'twcet', 'cisco'];
    ?>
    <!-- Alerts -->
    @include('components.alerts')
    <!-- Navbar -->
    <section id="navbar" class="fixed-top">
        <div class="container-lg">
            <div class="header p-0 px-lg-3 pb-lg-1 pt-lg-2 shadow-lg" id="header">
                <!-- Contact and social media -->
                <div class="contact-social d-none d-lg-block" id="header-contact-social">
                    <div class="container-fluid">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex justify-content-center align-items-center">
                                <!-- Change h-icon-2 to h-icon to see the rounded circle -->
                                <a href="mailTo: {{ env('EMAIL') }}" class="h-email align-items-center">
                                    <div class="h-icon-2"><i class="fas fa-envelope"></i></div>
                                    <div class="ms-2">{{ env('EMAIL') }}</div>
                                </a>
                                <div class="h-email align-items-center ms-3">
                                    <div class="h-icon-2"><i class="fas fa-phone-alt"></i></div>
                                    <div class="ms-2">677 811 238 | 676 356 549</div>
                                </div>
                            </div>
                            <div>
                                <a href="#" class="h-icon"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="h-icon"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="h-icon"><i class="fab fa-instagram"></i></a>
                                <a href="#" class="h-icon"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                    <hr>
                </div>
                <!-- End of contact and social media -->
                <nav class="navbar navbar-expand-lg">
                    <div class="container">
                        <a class="navbar-brand" href="{{ route('index') }}">
                            <img src="/storage/img/cot-logo-main.png" alt="{{ config('app.name') }}" class="logo">
                        </a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#cot-navbar" aria-controls="cot-navbar" aria-expanded="false"
                            aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="cot-navbar">
                            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('index') ? 'active' : '' }}"
                                        href="{{ route('index') }}">home</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                                        href="{{ route('about') }}">about</a>
                                </li>
                                <li class="nav-item dropdown d-lg-none">
                                    <a class="nav-link dropdown-toggle" href="#" role="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        undergraduate
                                    </a>
                                    <ul class="dropdown-menu">
                                        @foreach ($dept_data as $key => $value)
                                            <li><a class="dropdown-item"
                                                    href="{{ route('departmental-programs', [
                                                        'dept' => $key,
                                                        'option' => $value,
                                                        'type' => 'undergraduate',
                                                    ]) }}">
                                                    {{ $key }} engineering
                                                </a></li>
                                        @endforeach
                                    </ul>
                                </li>
                                <li class="nav-item dropdown d-lg-none">
                                    <a class="nav-link dropdown-toggle" href="#" role="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        postgraduate
                                    </a>
                                    <ul class="dropdown-menu">
                                        @foreach ($dept_data as $key => $value)
                                            <li><a class="dropdown-item"
                                                    href="{{ route('departmental-programs', [
                                                        'dept' => $key,
                                                        'option' => $value,
                                                        'type' => 'postgraduate',
                                                    ]) }}">
                                                    {{ $key }} engineering
                                                </a></li>
                                        @endforeach
                                    </ul>
                                </li>
                                <li class="nav-item dropdown d-lg-none">
                                    <a class="nav-link dropdown-toggle" href="#" role="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        continuous training
                                    </a>
                                    <ul class="dropdown-menu">
                                        @foreach ($cont_data as $item)
                                            <li class="text-uppercase"><a class="dropdown-item"
                                                    href="{{ route('continuous-training', ['option' => $item]) }}">
                                                    {{ $item }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('staffs') ? 'active' : '' }}"
                                        href="{{ route('staffs') }}">staffs</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('news') ? 'active' : '' }}"
                                        href="{{ route('news') }}">news</a>
                                </li>
                                <li class="nav-item dropdown d-lg-none">
                                    <a class="nav-link dropdown-toggle" href="#" role="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        students
                                    </a>
                                    <ul class="dropdown-menu main-dropdown">
                                        <li><a class="dropdown-item {{ request()->routeIs('excos') ? 'active' : '' }}"
                                                href="{{ route('excos', ['academic_year' => session('academic_year', '2019_2020'), 'type' => 'cotechsa']) }}">excos</a>
                                        </li>
                                        <li><a class="dropdown-item {{ request()->routeIs('requirements') ? 'active' : '' }}"
                                                href="{{ route('requirements', ['department' => 'computer']) }}">requirements</a>
                                        </li>
                                        <li><a class="dropdown-item {{ request()->routeIs('achievements') ? 'active' : '' }}"
                                                href="{{ route('achievements') }}">achievements</a></li>
                                    </ul>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                                        href="{{ route('contact') }}">contact</a>
                                </li>
                                <li class="nav-item">
                                    <a class="btn btn-apply" href="{{ route('apply') }}">apply</a>
                                </li>
                                <li class="nav-item d-none d-lg-block bar" id="triple-bar">
                                    <a class="nav-link" href="#">
                                        <i class="fas fa-bars"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
                <!-- Dropdown section -->
                <div class="dropdown-section d-none" id="dropdown-section">
                    <hr>
                    <div class="container-fluid">
                        <div class="row">
                            <!-- Under graduate -->
                            <div class="col-lg-3">
                                <h4>undergraduate</h4>
                                <div class="drop-options">
                                    @foreach ($dept_data as $key => $value)
                                        <a
                                            href="{{ route('departmental-programs', [
                                                'dept' => $key,
                                                'option' => $value,
                                                'type' => 'undergraduate',
                                            ]) }}">
                                            <div><i class="fas fa-greater-than"></i></div>
                                            <span>{{ $key }} engineering</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                            <!-- Post graduate -->
                            <div class="col-lg-3">
                                <h4>postgraduate</h4>
                                <div class="drop-options">
                                    @foreach ($dept_data as $key => $value)
                                        <a
                                            href="{{ route('departmental-programs', [
                                                'dept' => $key,
                                                'option' => $value,
                                                'type' => 'postgraduate',
                                            ]) }}">
                                            <div><i class="fas fa-greater-than"></i></div>
                                            <span>{{ $key }} engineering</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                            <!-- Continuous Training -->
                            <div class="col-lg-3">
                                <h4>continuous training</h4>
                                <div class="drop-options">
                                    @foreach ($cont_data as $item)
                                        <a href="{{ route('continuous-training', ['option' => $item]) }}">
                                            <div><i class="fas fa-greater-than"></i></div>
                                            <span class="text-uppercase">{{ $item }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                            <!-- Students -->
                            <div class="col-lg-3">
                                <h4>Students</h4>
                                <div class="drop-options">
                                    <a
                                        href="{{ route('excos', ['academic_year' => session('academic_year', '2019_2020'), 'type' => 'cotechsa']) }}">
                                        <div><i class="fas fa-greater-than"></i></div>
                                        <span>excos</span>
                                    </a>
                                    <a href="{{ route('requirements', ['department' => 'computer']) }}">
                                        <div><i class="fas fa-greater-than"></i></div>
                                        <span>requirements</span>
                                    </a>
                                    <a href="{{ route('achievements') }}">
                                        <div><i class="fas fa-greater-than"></i></div>
                                        <span>achievements</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End of navbar -->

    @yield('content')

    <!-- Footer -->
    <footer id="footer" class="mt-5">
        <div class="footer-widget pt-5 pb-3 pb-lg-0">
            <div class="container">
                <div class="row">
                    <!-- <div class="col-12">
                        <img src="/storage/img/cot-logo.png" alt="COT Buea" class="img-fluid">
                    </div> -->
                    <div class="col-sm-6 col-lg-3 mb-3">
                        <h4>our aim</h4>
                        <p>
                            We nurture, train, and bring up engineers and experts that are skilled and ready for the
                            global workspace.
                        </p>
                    </div>
                    <div class="col-sm-6 col-lg-3 mb-3">
                        <h4>address</h4>
                        <div class="info">
                            <div class="info-el">
                                <div><i class="fas fa-map-marker-alt"></i></div>
                                <span>P.O. Box 63 Buea, Cameroon</span>
                            </div>
                            <div class="info-el">
                                <div><i class="fas fa-phone-alt"></i></div>
                                <span>677 81 12 38 | 676 35 65 49</span>
                            </div>
                            <div class="info-el">
                                <div><i class="fas fa-envelope"></i></div>
                                <span>{{ env('EMAIL') }}</span>
                            </div>
                            <div class="info-el">
                                <div><i class="fab fa-whatsapp"></i></div>
                                <span>677 81 12 38</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3 mb-3">
                        <h4>options</h4>
                        <div class="options">
                            @foreach ($dept_data as $key => $value)
                                <div>
                                    <div class="square-dot"><i class="fas fa-square"></i></div>
                                    <a
                                        href="{{ route('departmental-programs', ['dept' => $key, 'option' => $value, 'type' => 'undergraduate']) }}">
                                        {{ $key }} engineering
                                    </a>
                                </div>
                            @endforeach
                            <div>
                                <div class="square-dot"><i class="fas fa-square"></i></div>
                                <a href="{{ route('continuous-training', ['option' => 'hnd']) }}">continuous
                                    training</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3 mb-3">
                        <h4>latest posts</h4>
                        <div class="posts">
                            @foreach ($footer_news as $item)
                                <div href="{{ route('single-news', ['title' => str_replace(' ', '-', $item->title)]) }}"
                                    class="post">
                                    <h5>
                                        <a
                                            href="{{ route('single-news', ['title' => str_replace(' ', '-', $item->title)]) }}">
                                            {{ $item->title }}
                                        </a>
                                    </h5>
                                    <div class="post-date">
                                        <i class="fas fa-calendar-check"></i>
                                        <span>{{ $item->created_at->format('M d, Y') }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <hr>
                <div class="copyright pb-2 pt-1 d-lg-flex justify-content-lg-between">
                    <p>
                        Copyright {{ \Carbon\Carbon::now()->format('Y') }}
                        {{ config('app.name') }} Buea. All Rights Reserved.
                    </p>
                    <div class="social-media">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
    </footer>
    <!-- End of footer -->

    <script src="/js/jquery.min.js"></script>
    <script src="/js/bootstrap.bundle.min.js"></script>
    <script src="/js/all.js"></script>
    <script src="/js/main.js"></script>
    <script src="/js/like.js"></script>

</body>

</html>
