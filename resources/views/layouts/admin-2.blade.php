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
                            @include('components.admin-links')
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
                            <div class="d-lg-none">
                                @include('components.admin-links')
                            </div>

                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    {{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu">
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item">Logout</button>
                                        </form>
                                    </li>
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
