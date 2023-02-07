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
                <div class="section-title">
                    <h4>step 1</h4>
                </div>
                <p>Head to <a href="https://ubstudent.online/admission" target="_blank">https://ubstudent.online/admission</a>
                    and click on
                    the <strong class="text-cot">Create Application Account</strong> button as shown below.</p>
                <img src="/storage/img/register-cot/admission.png" alt="Admission into COT" class="img-fluid w-100 shadow">
                <hr>
            </div>
            <div>
                <div class="section-title">
                    <h4>step 2</h4>
                </div>
                <p>Fill in your:
                <ul>
                    <li>Name</li>
                    <li>Date of birth</li>
                    <li>Select <em>Entrance exam</em></li>
                    <li>Email</li>
                    <li>Password and confirm password</li>
                </ul>
                </p>
                <img src="/storage/img/register-cot/admission-form.png" alt="Admission into COT"
                    class="img-fluid w-100 shadow">
                <hr>
            </div>
            <div>
                <div class="section-title">
                    <h4>step 3</h4>
                </div>
                <p>Click on the <em class="text-cot">Continue</em> button referring to the <strong class="text-cot">College
                        of Technology</strong> to
                    continue.</p>
                <img src="/storage/img/register-cot/click-cot.png" alt="Admission into COT" class="img-fluid w-100 shadow">
                <hr>
            </div>

            <div class="fs-5 text-danger">
                <em>NB: These procedures are incomplete and will be completed when the upcoming registration into COT Buea
                    will
                    be open.</em>
            </div>
            {{-- <div>
                <p>The video below fully shows the steps on how to apply into the College of Technology, University of Buea.
                </p>
                <div class="ratio ratio-16x9">
                    <iframe src="https://www.youtube.com/embed/b6GgaJWcbww" title="How to register into COT Buea"
                        allowfullscreen></iframe>
                </div>
            </div> --}}
        </div>
    </section>
@endsection
