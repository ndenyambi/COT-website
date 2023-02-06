@extends('layouts.app')

@section('content')
    @include('components.jumbo', ['title' => 'exco members'])
    <section id="excos" class="my-5">
        <div class="container">
            <div class="section-title">
                <h1>the exco members</h1>
            </div>
            <p>
                Exco members are the student administrators under the university of Buea. This page showcases the Exco
                members of COT under the COTECHSA, Computer, Electrical and Mechanical categories for the various academic
                years.
            </p>

            <hr>
            <ul class="nav nav-pills nav-fill text-capitalize">
                @foreach ($types as $t)
                    <li class="nav-item">
                        <a class="nav-link {{ $t == 'cotechsa' ? 'text-uppercase' : '' }}
                         {{ $t == $type ? 'active' : '' }}"
                            href="{{ route('excos', ['academic_year' => session('academic_year'), 'type' => $t]) }}">
                            {{ $t }}
                        </a>
                    </li>
                @endforeach
            </ul>
            <!-- selected department members -->
            <div class="d-lg-flex justify-content-lg-between align-items-lg-center mb-4 title-date">
                <div class="section-title mt-4">
                    <h4>{{ $type == 'cotechsa' ? 'COTECHSA' : $type }} members</h4>
                </div>
                <form action="{{ route('change-year') }}" method="POST" id="changeYear">
                    @csrf
                    <input type="hidden" name="type" value="{{ $type }}">
                    <select name="academic_year" id="years" class="line-select">
                        @foreach ($academic_years as $yr)
                            <option value="{{ $yr }}" {{ $yr == $academic_year ? 'selected' : '' }}>
                                {{ str_replace('_', '/', $yr) }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
            @if ($excos->count() > 0)
                <div class="row">
                    @foreach ($excos as $exco)
                        <div class="col-sm-6 col-lg-3">
                            <div class="member shadow-lg">
                                <img src="/storage/{{ $exco->photo }}" alt="{{ $exco->name }}" class="img-fluid">
                                <div class="info p-2">
                                    <h5>{{ $exco->name }}</h5>
                                    <p>{{ $exco->post }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{ $excos->links() }}
            @else
                <div class="alert alert-info text-center">
                    There are not Exco members for this option for this academic year.
                </div>
            @endif
        </div>
    </section>
@endsection
