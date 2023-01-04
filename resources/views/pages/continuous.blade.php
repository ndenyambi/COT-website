@extends('layouts.app')

@section('content')
    @include('components.jumbo', [
        'title' => strtoupper($option),
    ])

    <section class="my-5" id="b-tech">
        <div class="container">
            <!-- <div class="section-title text-center d-lg-none">
                    <h1>department of computer engineering</h1>
                </div> -->
            <div class="row">
                <div class="col-lg-6 order-2 order-lg-1 mb-3">
                    <div class="section-title">
                        <h4>description</h4>
                    </div>
                    <p>Computer engineering is a 3 year program which is divided into three specialties namely: software
                        engineering, data science and networking and seeks to provide quality instruction at undergraduate
                        level. It also encourages hands-on,
                        which would enable its graduates to be able to harness forces and exploit resources so that they can
                        be instruments for development. In this respect, the undergraduate courses lay emphasis on the
                        teaching of basic Engineering principles
                        and on the applications of various Engineering concepts, enhanced by practical sessions. The
                        department also offers a professional Higher National Diploma (HND) programme in two years.
                    </p>
                    <hr>
                    <!-- Qualification offered -->
                    <h4 class="degree">Qualification offered: <span>bachelor of technology</span></h4>
                    <hr>
                </div>
                <div class="col-lg-6 order-1 order-lg-2 mb-3">
                    <img src="/storage/img/dept.jpg" alt="" class="img-fluid h-100 w-100">
                </div>
            </div>
            <!-- Entry requirements -->
            <div class="mb-5">
                <div class="section-title">
                    <h4>entry requirements</h4>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">General Certificate of Education Ordinary Level in at least four science
                        subjects; and General Certificate of Education Advanced Level in at least two science subjects.
                    </li>
                    <li class="list-group-item">Baccalaureat C, D, E, FI, F2, F3 or BT (MSIE, MAV, MEM).</li>
                    <li class="list-group-item">General Certificate of Education Technical Ordinary and Advanced Level in
                        relevant subjects. </li>
                    <li class="list-group-item">Any other certificates recognized as equivalent by the Ministry of Higher
                        Education.</li>
                    <li class="list-group-item">
                        <div class="mt-3">
                            <a href="/storage/img/about.jpeg" class="btn btn-cot" download>
                                <i class="fas fa-download"></i>
                                <span class="ms-1">Download Communique</span>
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
            <!-- Graduation requirements //Static -->
            <div class="mb-5">
                <div class="section-title">
                    <h4>graduation requirements</h4>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">B.Tech. in Computer Engineering.</li>
                    <li class="list-group-item">In order to be awarded the degree of B.Tech. in Computer Engineering a total
                        of 180 credits is required.</li>
                </ul>
            </div>
            <!-- Specialties -->
            <div class="section-title">
                <h4>specialties</h4>
            </div>
            <ul class="nav nav-pills nav-fill text-capitalize">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="#">software</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">networking</a>
                </li>
            </ul>
            <!-- Based on the specialty chosen -->
            <div class="section-title mt-5">
                <h4>objectives of degree program</h4>
            </div>
            <p>
                The Department seeks to provide quality instruction at undergraduate level. It also encourages hands-on,
                which would enable its graduates to be able to harness forces and exploit resources so that they can be
                instruments for development. In this respect,
                the undergraduate courses lay emphasis on the teaching of basic Engineering principles and on the
                applications of various Engineering concepts, enhanced by practical sessions. The department also offers a
                professional Higher National Diploma
                (HND) programme in two years. The specific objectives for the Software Engineering are:
            </p>
            <!-- List of objectives -->
            <ul class="list">
                <li> To produce graduates who are well-educated in the fundamental concepts of Software Engineering.</li>
                <li>To produce graduates who are capable of continuing their professional development throughout their
                    career by combining theory with its application in Computer Engineering practice.</li>
                <li>To build human resource capacity in the Software Engineering discipline in both the public and private
                    sectors to students who wish to become proficient in Software development in a variety of platforms
                    using a methodical approach.</li>
            </ul>
            <hr>
            <!-- List of skills to be acquired -->
            <div class="section-title">
                <h4>skills to be acquired</h4>
            </div>
            <ul class="list">
                <li> To produce graduates who are well-educated in the fundamental concepts of Software Engineering.</li>
                <li>To produce graduates who are capable of continuing their professional development throughout their
                    career by combining theory with its application in Computer Engineering practice.</li>
                <li>To build human resource capacity in the Software Engineering discipline in both the public and private
                    sectors to students who wish to become proficient in Software development in a variety of platforms
                    using a methodical approach.</li>
            </ul>
            <hr>
            <!-- List of employment opportunities -->
            <div class="section-title">
                <h4>employment opportunities</h4>
            </div>
            <ul class="list">
                <li> To produce graduates who are well-educated in the fundamental concepts of Software Engineering.</li>
                <li>To produce graduates who are capable of continuing their professional development throughout their
                    career by combining theory with its application in Computer Engineering practice.</li>
                <li>To build human resource capacity in the Software Engineering discipline in both the public and private
                    sectors to students who wish to become proficient in Software development in a variety of platforms
                    using a methodical approach.</li>
            </ul>
            <!-- degree offered //dynamic -->
            <hr>
            <h4 class="degree">degree offered: <span>b-tech computer engineering</span></h4>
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
                        <tr class="text-capitalize">
                            <td>1</td>
                            <td>CEC317</td>
                            <td>database I</td>
                            <td>4</td>
                            <td>Mr. denis</td>
                            <td>300</td>
                            <td>first</td>
                        </tr>
                        <tr class="text-capitalize">
                            <td>2</td>
                            <td>CEC315</td>
                            <td>Cloud computing</td>
                            <td>4</td>
                            <td>Mr. Kometa</td>
                            <td>300</td>
                            <td>first</td>
                        </tr>
                        <tr class="text-capitalize">
                            <td>3</td>
                            <td>CEC319</td>
                            <td>dynamic web design</td>
                            <td>4</td>
                            <td>Dr. tchapga</td>
                            <td>300</td>
                            <td>first</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
