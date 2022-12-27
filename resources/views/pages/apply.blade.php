@extends('layouts.app')

@section('content')
    @include('components.jumbo', ['title' => 'how to register'])
    <section id="apply" class="my-5 apply">
        <div class="container">
            <div class="section-title">
                <h1>how to apply into cot buea </h1>
            </div>
            <!-- paragraph -->
            <div>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Pariatur nostrum et rerum harum itaque nam
                    maiores. At consequatur esse labore inventore obcaecati consequuntur in quibusdam distinctio ipsam. Rem,
                    deleniti soluta.</p>
                <img src="/storage/img/about.jpeg" alt="" class="img-fluid w-100">
                <hr>
            </div>
            <div>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Pariatur nostrum et rerum harum itaque nam
                    maiores. At consequatur esse labore inventore obcaecati consequuntur in quibusdam distinctio ipsam. Rem,
                    deleniti soluta.</p>
                <img src="/storage/img/about.jpeg" alt="" class="img-fluid w-100">
                <hr>
            </div>
            <div>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Pariatur nostrum et rerum harum itaque nam
                    maiores. At consequatur esse labore inventore obcaecati consequuntur in quibusdam distinctio ipsam. Rem,
                    deleniti soluta.</p>
                <img src="/storage/img/about.jpeg" alt="" class="img-fluid w-100">
                <hr>
            </div>
            <div>
                <p>The video below fully shows the steps on how to apply into the College of Technology, University of Buea.
                </p>
                <div class="ratio ratio-16x9">
                    <iframe src="https://www.youtube.com/embed/b6GgaJWcbww" title="How to register into COT Buea"
                        allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </section>
@endsection
