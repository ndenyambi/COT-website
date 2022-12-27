@extends('layouts.app')

@section('content')
    @include('components.jumbo', ['title' => 'about us'])

    <section id="about" class="about my-5">
        <div class="container">
            <div class="section-title text-center">
                <h1>college of technology</h1>
            </div>
            <!-- History -->
            <div class="section-title">
                <h4>History</h4>
            </div>
            <p>
                The College of Technology was created as a component of the University of Buea by Decree No 93/034 of 19
                January 1993. College started operating fully in 2012 even though it was created in January 1993. It started
                with two Departments, Electrical and
                Electronic Engineering and Computer Engineering but presently has three departments with the most recent
                being Mechanical Engineering.
            </p>
            <p>College has had two Directors with the pioneer been Dr. Ningo N. Ndeh from 2010 to 2015, and the present
                Director Dr. Michael Ekonde Sone from 2015 till date.</p>
            <p>College has won so many national awards during student’s forum and MTN competition. College has academic
                partnership with HOWARD University, USA and University WEST Sweden. College runs academic programmes with
                various options, professional
                programmes with short certification courses.</p>
            <hr>
            <!-- Vision -->
            <div class="section-title">
                <h4>vision</h4>
            </div>
            <div class="row">
                <div class="col-lg-6 order-2 order-lg-1 mb-3">
                    <p>
                        The COT aims to be a benchmark technological institution not only by offering nationally and
                        regionally recognized full-time and part-time educational programmes across a spectrum of
                        engineering disciplines using traditional and leading edge teaching
                        technologies and methods but also by pioneering innovative programmes, whose graduates will respond
                        to the critical national and sub-regional development needs and compete successfully in the global
                        job market.
                    </p>
                    <p class="slogan mt-2">train locally, qualify globally</p>
                </div>
                <div class="col-lg-6 order-1 order-lg-2 mb-3">
                    <img src="/storage/img/hero-1.jpeg" alt="" class="img-fluid w-100 h-100">
                </div>
            </div>
            <!-- Mission -->
            <div class="section-title">
                <h4>Mission</h4>
            </div>
            <p>
                In fulfillment of its vision, COT will produce highly competent senior level technicians in critical
                engineering fields imbued with the skills to be immediately productive on the job or capable of sustainable
                self-employment.
            </p>
            <p>To achieve its mission, the COT will undertake to fulfill the following objectives:</p>
            <ol class="list-group list-group-numbered list-group-flush">
                <li class="list-group-item">Provide basic and specialized education in a learner-centred environment, which
                    will enable life-long learning. </li>
                <li class="list-group-item">Emphasize hands-on training so that graduates are immediately effective in the
                    job.</li>
                <li class="list-group-item">Create enduring relations with industry for internships and continuous dialogue
                    on academic programmes and with professionals for supervision of students during internships.</li>
                <li class="list-group-item">Create opportunities for professionals to present problems and the solutions
                    they provided, emphasizing the engineering/scientific content, teamwork, and leadership skills.</li>
                <li class="list-group-item">Provide extended continuing education and skills conversion to working
                    professionals and to graduates of general disciplines.</li>
                <li class="list-group-item">Encourage research not only for the creation of new knowledge but also for
                    application to the solution of practical problems of industry.</li>
                <li class="list-group-item"> Provide training in professional domains to graduates of faculties in order to
                    improve on their (self) employment potentials.</li>
            </ol>
            <!-- Outcomes -->
            <div class="section-title mt-4">
                <h4>Outcomes</h4>
            </div>
            <p>Upon graduation from the COT, students will:</p>
            <ul class="list">
                <li>Possess in depth theoretical knowledge and practical skills of a chosen technical domain.</li>
                <li>Be able to transform acquired skills and knowledge to problem-solving capability on the job.</li>
                <li>Be flexible to function effectively in different types of work environments.</li>
                <li>Function effectively as a member of a work team.</li>
                <li>Possess effective oral and written communication skills.</li>
                <li>Have acquired fluency in information and communications technologies for use in personal, professional,
                    and societal development.</li>
                <li>Be imbued with a healthy respect for the environment.</li>
                <li>Understand the consequences of engineering and technology on society.</li>
            </ul>
        </div>
    </section>
@endsection
