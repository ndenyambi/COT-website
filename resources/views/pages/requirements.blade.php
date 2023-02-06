@extends('layouts.app')

@section('content')
    @include('components.jumbo', ['title' => 'students requirements'])
    <section id="s-req" class="s-req my-5">
        <div class="container">
            <!-- Calendar -->
            <div class="section-title">
                <h1>UB calendar</h1>
            </div>
            <p>The university of Buea academic calendar is a document that contains the various activities needed to carried
                out by the institution for a particular academic year.</p>
            <div class="my-3 text-center">
                <a href="/storage/{{ $calendar }}" class="btn btn-cot" download="UB calendar">
                    <i class="fas fa-download"></i>
                    <span class="ms-1">Download Calendar</span>
                </a>
            </div>
            <hr>
            <!-- Timetable -->
            <div class="section-title">
                <h1>timetable</h1>
            </div>
            <p>The timetables contains the courses, venues and time per week for the various levels for each semester and
                academic year for the various departments of the College of Technology</p>
            <!-- Departmental selector -->
            <div class="text-center mt-4">
                <form action="{{ route('change-department') }}" id="changeDeptForm" method="post">
                    @csrf
                    <select name="department" onchange="changeDept()" class="line-select text-capitalize">
                        @foreach ($departments as $d)
                            <option value="{{ $d }}" {{ $d == $department ? 'selected' : '' }}>
                                {{ $d }} engineering
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
            <!-- Timetables based on the selected department -->

            @if ($requirements->count() > 0)
                @foreach ($requirements as $id => $item)
                    <!-- {{ $item->class }} -->
                    <div class="section-title mt-4">
                        <h4>{{ $id + 1 }}. {{ $item->class }}</h4>
                    </div>
                    <a href="/storage/{{ $item->photo }}" target="_blank">
                        <img src="/storage/{{ $item->photo }}"
                            alt="{{ config('app.name') }} {{ $item->class }} timetable" class="img-fluid w-100">
                    </a>
                    <div class="my-3 text-center">
                        <a href="/storage/{{ $item->photo }}" class="btn btn-cot"
                            download="{{ $item->class }} timetable">
                            <i class="fas fa-download"></i>
                            <span class="ms-1">Download Timetable</span>
                        </a>
                    </div>
                @endforeach
            @else
                <div class="alert alert-info text-center mt-4">
                    The requirements of this department are still to be published;
                    please check again later.
                </div>
            @endif
        </div>
    </section>
@endsection
