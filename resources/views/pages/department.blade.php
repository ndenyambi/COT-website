@extends('layouts.app')

@section('content')
    @include('components.jumbo', ['title' => $department->name . ' engineering'])
    <section class="my-5" id="b-tech">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 order-2 order-lg-1 mb-3">
                    <div class="section-title">
                        <h4>description</h4>
                    </div>
                    <p>{{ $department->description }}</p>
                    <hr>
                    <!-- Qualification offered -->
                    <h4 class="degree">Qualification offered: <span>{{ $department->qualification }}</span></h4>
                    <hr>
                </div>
                <div class="col-lg-6 order-1 order-lg-2 mb-3">
                    <img src="/storage/{{ $department->photo }}" alt="{{ $department->name }}" class="img-fluid h-100 w-100">
                </div>
            </div>
            <!-- Entry requirements -->
            <div class="mb-5">
                <div class="section-title">
                    <h4>entry requirements</h4>
                </div>
                <ul class="list-group list-group-flush">
                    @foreach ($department->entry_requirements as $item)
                        <li class="list-group-item">{{ $item }}</li>
                    @endforeach
                    @if ($type == 'undergraduate')
                        <li class="list-group-item">
                            <div class="mt-3">
                                <a href="/storage/{{ $communique }}" class="btn btn-cot" download="COT communique">
                                    <i class="fas fa-download"></i>
                                    <span class="ms-1">Download Communique</span>
                                </a>
                            </div>
                        </li>
                    @endif
                </ul>
            </div>
            <!-- Graduation requirements -->
            <div class="mb-5">
                <div class="section-title">
                    <h4>graduation requirements</h4>
                </div>
                <ul class="list-group list-group-flush">
                    @foreach ($department->graduation_requirements as $item)
                        <li class="list-group-item">{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
            <!-- Specialties -->
            <div class="section-title">
                <h4>specialties</h4>
            </div>
            <ul class="nav nav-pills nav-fill text-capitalize">
                @foreach ($options as $item)
                    <li class="nav-item">
                        <a class="nav-link {{ $item == $option->name ? 'active' : '' }}"
                            href="{{ route('departmental-programs', [
                                'dept' => $department->name,
                                'option' => str_replace(' ', '-', $item),
                                'type' => $type,
                            ]) }}">
                            {{ $item }}
                        </a>
                    </li>
                @endforeach
            </ul>
            <!-- Based on the specialty chosen -->
            <div class="section-title mt-5">
                <h4>objectives of degree program</h4>
            </div>
            <p>{{ $option->description }}</p>
            <!-- List of objectives -->
            <ul class="list">
                @foreach ($option->objectives as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
            <hr>
            <!-- List of skills to be acquired -->
            <div class="section-title">
                <h4>skills to be acquired</h4>
            </div>
            <ul class="list">
                @foreach ($option->skills as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
            <hr>
            <!-- List of employment opportunities -->
            <div class="section-title">
                <h4>employment opportunities</h4>
            </div>
            <ul class="list">
                @foreach ($option->opportunities as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
            <!-- degree offered //dynamic -->
            <hr>
            <h4 class="degree">degree offered: <span>{{ $option->degree }}</span></h4>
            <hr>
            <!-- Available courses -->
            <div class="section-title mt-3">
                <h4>available courses</h4>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Code</th>
                            <th>Title</th>
                            <th>CV</th>
                            <th>Master</th>
                            <th>Level</th>
                            <th>Semester</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($courses as $id => $course)
                            <tr class="text-capitalize">
                                <td>{{ ++$id }}</td>
                                <td>{{ $course->code }}</td>
                                <td>{{ $course->title }}</td>
                                <td>{{ $course->credit_value }}</td>
                                <td>{{ $course->master }}</td>
                                <td>{{ $course->level }}</td>
                                <td>{{ $course->semester }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
