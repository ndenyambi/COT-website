@extends('layouts.admin')

@section('content')
    <div class="row g-0">
        <div class="col-lg-3">
            <div class="sidebar-container">
                {{-- Sidebar --}}
                <aside class="sidebar d-none d-lg-block py-4 pe-3" id="sidebar">
                    <div class="container">
                        <div class="d-flex align-items-center sidebar-logo">
                            <img src="/storage/img/cot.png" alt="{{ config('app.name') }}">
                            <h1>admin dashboard</h1>
                        </div>
                        <ul class="nav flex-column">
                            <!-- One link -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle {{ request()->routeIs('admin-staff*') ? 'active' : '' }}"
                                    aria-current="page" data-bs-toggle="dropdown" href="#">
                                    <span><i class="fas fa-users"></i></span>
                                    <span>staffs</span>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin-staffs') }}">show</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin-staff-create') }}">create</a></li>
                                </ul>
                            </li>
                            <!-- One link -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle  {{ request()->routeIs('admin-testimonial*') ? 'active' : '' }}"
                                    aria-current="page" data-bs-toggle="dropdown" href="#">
                                    <span><i class="fas fa-comments"></i></span>
                                    <span>testimonials</span>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin-testimonials') }}">show</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin-testimonial-create') }}">create</a>
                                    </li>
                                </ul>
                            </li>
                            <!-- One link -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle  {{ request()->routeIs('admin-exco*') ? 'active' : '' }}"
                                    aria-current="page" data-bs-toggle="dropdown" href="#">
                                    <span><i class="fas fa-users-slash"></i></span>
                                    <span>excos</span>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin-excos') }}">show</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin-exco-create') }}">create</a>
                                    </li>
                                </ul>
                            </li>
                            <!-- One link -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle  {{ request()->routeIs('admin-news*') ? 'active' : '' }}"
                                    aria-current="page" data-bs-toggle="dropdown" href="#">
                                    <span><i class="fab fa-hacker-news-square"></i></span>
                                    <span>news</span>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin-news') }}">show</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin-news-create') }}">create</a>
                                    </li>
                                </ul>
                            </li>
                            <!-- One link -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle  {{ request()->routeIs('admin-achievement*') ? 'active' : '' }}"
                                    aria-current="page" data-bs-toggle="dropdown" href="#">
                                    <span><i class="fas fa-gifts"></i></span>
                                    <span>achievements</span>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin-achievements') }}">show</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin-achievement-create') }}">create</a>
                                    </li>
                                </ul>
                            </li>
                            <!-- One link -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle  {{ request()->routeIs('admin-requirement*') ? 'active' : '' }}"
                                    aria-current="page" data-bs-toggle="dropdown" href="#">
                                    <span><i class="fas fa-hand-holding-water"></i></span>
                                    <span>requirements</span>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin-requirements') }}">show</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin-requirement-create') }}">create</a>
                                    </li>
                                </ul>
                            </li>
                            <!-- One link -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle  {{ request()->routeIs('admin-department*') ? 'active' : '' }}"
                                    aria-current="page" data-bs-toggle="dropdown" href="#">
                                    <span><i class="fas fa-school"></i></span>
                                    <span>departments</span>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin-department-create') }}">create</a>
                                    </li>
                                    <li><a class="dropdown-item"
                                            href="{{ route('admin-department-option-create') }}">create
                                            option</a>
                                    </li>
                                </ul>
                            </li>
                            <!-- One link -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle  {{ request()->routeIs('admin-course*') ? 'active' : '' }}"
                                    aria-current="page" data-bs-toggle="dropdown" href="#">
                                    <span><i class="fas fa-book"></i></span>
                                    <span>courses</span>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin-courses') }}">show</a>
                                    </li>
                                    <li><a class="dropdown-item" href="{{ route('admin-course-create') }}">create</a>
                                    </li>
                                </ul>
                            </li>

                            <!-- One link -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle  {{ request()->routeIs('admin-faq*') ? 'active' : '' }}"
                                    aria-current="page" data-bs-toggle="dropdown" href="#">
                                    <span><i class="fas fa-question"></i></span>
                                    <span>FAQs</span>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('admin-faqs') }}">show</a>
                                    </li>
                                    <li><a class="dropdown-item" href="{{ route('admin-faq-create') }}">create</a>
                                    </li>
                                </ul>
                            </li>

                        </ul>
                    </div>
                </aside>
                {{-- End of sidebar --}}
            </div>
        </div>
        <div class="col-lg-9">
            {{-- Navbar --}}
            <nav class="navbar navbar-expand-lg">
                <div class="container">
                    <a class="navbar-brand" href="#">{{ config('app.name') }}</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    admin
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">logout</a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
            {{-- End of navbar --}}
            <main class="py-3" style="margin-top:4rem">
                @yield('content-2')
            </main>
        </div>
    </div>
@endsection
