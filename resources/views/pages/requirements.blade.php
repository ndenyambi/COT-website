@extends('layouts.app')

@section('content')
    @include('components.jumbo', ['title' => 'students requirements'])
    <section id="s-req" class="s-req my-5">
        <div class="container">
            <!-- Calendar -->
            <div class="section-title">
                <h1>UB calendar</h1>
            </div>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quas vitae officiis, vel amet rem porro repellat
                expedita quasi minima quidem laudantium a architecto eaque voluptates veritatis quae sunt! Quaerat, in.</p>
            <!-- <a href="/storage/img/about.jpeg" target="_blank">
                        <img src="/storage/img/about.jpeg" alt="" class="img-fluid w-100">
                    </a> -->
            <div class="my-3 text-center">
                <a href="/storage/img/about.jpeg" class="btn btn-cot" download>
                    <i class="fas fa-download"></i>
                    <span class="ms-1">Download Calendar</span>
                </a>
            </div>
            <hr>
            <!-- Timetable -->
            <div class="section-title">
                <h1>timetable</h1>
            </div>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nihil ad, assumenda explicabo quo omnis vitae
                dolore doloremque quas magni hic, rerum facilis perspiciatis fugiat repudiandae est aliquam possimus
                corporis excepturi?</p>
            <!-- Departmental selector -->
            <div class="text-center mt-4">
                <select name="academic_year" class="line-select text-capitalize">
                    <option value="">computer engineering</option>
                    <option value="">electrical engineering</option>
                    <option value="">mechanical engineering</option>
                </select>
            </div>
            <!-- Timetables based on the selected department -->
            <!-- Level 200 -->
            <div class="section-title mt-4">
                <h4>1. level 200</h4>
            </div>
            <a href="/storage/img/about.jpeg" target="_blank">
                <img src="/storage/img/about.jpeg" alt="" class="img-fluid w-100">
            </a>
            <div class="my-3 text-center">
                <a href="/storage/img/about.jpeg" class="btn btn-cot" download>
                    <i class="fas fa-download"></i>
                    <span class="ms-1">Download Timetable</span>
                </a>
            </div>
            <!-- Level 300 -->
            <div class="section-title mt-4">
                <h4>2. level 300</h4>
            </div>
            <a href="/storage/img/about.jpeg" target="_blank">
                <img src="/storage/img/about.jpeg" alt="" class="img-fluid w-100">
            </a>
            <div class="my-3 text-center">
                <a href="/storage/img/about.jpeg" class="btn btn-cot" download>
                    <i class="fas fa-download"></i>
                    <span class="ms-1">Download Timetable</span>
                </a>
            </div>
            <!-- Level 400 -->
            <div class="section-title mt-4">
                <h4>3. level 400</h4>
            </div>
            <a href="/storage/img/about.jpeg" target="_blank">
                <img src="/storage/img/about.jpeg" alt="" class="img-fluid w-100">
            </a>
            <div class="my-3 text-center">
                <a href="/storage/img/about.jpeg" class="btn btn-cot" download>
                    <i class="fas fa-download"></i>
                    <span class="ms-1">Download Timetable</span>
                </a>
            </div>
            <!-- Masters -->
            <div class="section-title mt-4">
                <h4>4. Masters</h4>
            </div>
            <a href="/storage/img/about.jpeg" target="_blank">
                <img src="/storage/img/about.jpeg" alt="" class="img-fluid w-100">
            </a>
            <div class="my-3 text-center">
                <a href="/storage/img/about.jpeg" class="btn btn-cot" download>
                    <i class="fas fa-download"></i>
                    <span class="ms-1">Download Timetable</span>
                </a>
            </div>
        </div>
    </section>
@endsection
