@extends('layouts.app')

@section('content')
    {{-- {{ dd($staff->toArray()) }} --}}
    <div id="staff-profile">
        <div class="container main-container my-5">
            <!-- Name -->
            <h1 class="staff-name d-lg-none">{{ $staff->name }}</h1>
            <div class="row">
                <div class="col-lg-5">
                    <img src="/storage/{{ $staff->photo }}" alt="{{ $staff->name }}"
                        style="width:100%;height:350px;object-fit:fill;" class="img-fluid">
                </div>
                <div class="col-lg-7">
                    <!-- Name -->
                    <h1 class="staff-name d-none d-lg-inline-block">{{ $staff->name }}</h1>
                    <!-- Post -->
                    <h5 class="staff-post mt-3 mt-lg-0">{{ $staff->post }}</h5>
                    <!-- Short description -->
                    <p>{{ $staff->description }}</p>
                    <hr>
                    <div class="section-title">
                        <h1>Professional Skills</h1>
                    </div>
                    <!-- Professional skills -->
                    <div class="bg-skills p-3">
                        <div class="row">
                            @foreach ($staff->skills as $key => $value)
                                <div class="col-sm-6 mb-1">
                                    <!-- One skill -->
                                    <div class="skill">
                                        <div class="d-flex justify-content-between align-items-center skill-title">
                                            <span>{{ $key }}</span>
                                            <span>{{ $value }}%</span>
                                        </div>
                                        <div class="progress">
                                            <div class="progress-bar" role="progressbar" aria-label="{{ $key }}"
                                                style="width: {{ $value }}%;" aria-valuenow="{{ $value }}"
                                                aria-valuemin="0" aria-valuemax="100">{{ $value }}%
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="row my-5">
                <!-- quick contact -->
                <div class="col-lg-{{ $col_size }} mb-3">
                    <div class="bg-skills p-3" id="quick-contact">
                        <h4 class="text-capitalize">quick contact</h4>
                        <div class="mt-2">
                            <div class="contact-info">
                                <div><i class="fas fa-envelope"></i></div>
                                <a href="mailTo:tchapga.christian@ubuea.cm">
                                    {{ $staff->email }}
                                </a>
                            </div>
                            <div class="contact-info">
                                <div><i class="fas fa-phone-alt"></i></div>
                                <div>
                                    {{ $staff->phone_number }}
                                </div>
                            </div>
                            <div class="social-links">
                                <a href="{{ $staff->facebook }}" target="_blank"><i class="fab fa-facebook"></i></a>
                                <a href="{{ $staff->twitter }}" target="_blank"><i class="fab fa-twitter"></i></a>
                                <a href="{{ $staff->linkedin }}" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- degrees -->
                <div class="col-lg-{{ $col_size }} mb-3 mt-3 mt-lg-0">
                    <div class="section-title">
                        <h1>degrees acquired</h1>
                    </div>
                    <ul class="list-group list-group-flush">
                        @foreach ($staff->degrees as $item)
                            <li class="list-group-item">{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>

                <!-- courses taught -->
                @if (count($staff->courses) > 0)
                    <div class="col-lg-4">
                        <div class="section-title">
                            <h1>courses taught</h1>
                        </div>
                        <ul class="list-group list-group-flush">
                            @foreach ($staff->courses as $item)
                                <li class="list-group-item text-capitalize">{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
            <!-- Biography -->
            <div class="section-title">
                <h1>biography</h1>
            </div>
            {!! $staff->biography !!}

            @if (count($staff->books_publications) > 0)
                <!-- Books and publications -->
                <div class="section-title mt-5">
                    <h1>books and publications</h1>
                </div>
                <div class="list-group list-group-flush list-group-numbered">
                    @foreach ($staff->books_publications as $title => $link)
                        <a href="{{ $link }}" target="_blank" class="list-group-item list-group-item-action">
                            {{ $title }}
                        </a>
                    @endforeach
                </div>
            @endif
            @if (count($staff->conferences_submits) > 0)
                <!-- Conferences and submits -->
                <div class="section-title mt-3">
                    <h1>Conferences and submits</h1>
                </div>
                <ul class="list-group list-group-flush">
                    @foreach ($staff->conferences_submits as $item)
                        <li class="list-group-item">{{ $item }}</li>
                    @endforeach
                </ul>
            @endif
            @if (count($staff->certifications_trainings) > 0)
                <!-- Certifications and trainings -->
                <div class="section-title mt-3">
                    <h1>Certifications and trainings</h1>
                </div>
                <ul class="list-group list-group-flush">
                    @foreach ($staff->certifications_trainings as $item)
                        <li class="list-group-item">{{ $item }}</li>
                    @endforeach
                </ul>
            @endif
            @if (count($staff->distinctions) > 0)
                <!-- Distinctions -->
                <div class="section-title mt-3">
                    <h1>Distinctions</h1>
                </div>
                <ul class="list-group list-group-flush">
                    @foreach ($staff->distinctions as $item)
                        <li class="list-group-item">{{ $item }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endsection
