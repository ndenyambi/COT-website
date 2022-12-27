@extends('layouts.app')

@section('content')
    @include('components.jumbo', ['title' => 'contact us'])
    <section id="contact" class="contact my-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-3">
                    <div class="box shadow-lg p-3 text-center h-100">
                        <div class="c-icon"><i class="fas fa-map-marked"></i></div>
                        <h4>address</h4>
                        <p>P.O. Box 63 Buea, Cameroon</p>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="box shadow-lg p-3 text-center h-100">
                        <div class="c-icon"><i class="far fa-envelope"></i></div>
                        <h4>email address</h4>
                        <p>{{ env('EMAIL') }}</p>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="box shadow-lg p-3 text-center h-100">
                        <div class="c-icon"><i class="fas fa-phone-alt"></i></div>
                        <h4>phone numbers</h4>
                        <p>677811238 / 676356549</p>
                    </div>
                </div>
            </div>
            <!-- Social media -->
            <div class="section-title mt-4 text-center">
                <h1>social media links</h1>
            </div>
            <div class="row">
                <div class="col-8 offset-2 col-sm-8 offset-sm-2 col-md-6 offset-md-3">
                    <div class="d-flex justify-content-between align-items-center s-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
            <div class="row mt-5">
                <!-- Google map -->
                <div class="col-lg-6 mb-3">
                    <div class="ratio ratio-16x9 w-100 h-100">
                        <iframe src="{{ env('GOOGLE_MAP') }}" title="YouTube video" allowfullscreen></iframe>
                    </div>
                </div>
                <div class="col-lg-6 mb-3">
                    <div class="section-title">
                        <h1>get in touch</h1>
                    </div>
                    <form class="contact-form" method="POST" action="{{ route('contact') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <input type="text" name="name" placeholder="Name"
                                    class="form-control form-control-lg @error('name')
                                        is-invalid
                                    @enderror"
                                    value="{{ old('name') }}">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-4">
                                <input type="text" name="email" placeholder="Email"
                                    class="form-control form-control-lg @error('email')
                                        is-invalid
                                    @enderror"
                                    value="{{ old('email') }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <input type="text" name="phone" placeholder="Phone"
                                    class="form-control form-control-lg @error('phone')
                                        is-invalid
                                    @enderror"
                                    value="{{ old('phone') }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-4">
                                <input type="text" name="subject" placeholder="Subject"
                                    class="form-control form-control-lg @error('subject')
                                        is-invalid
                                    @enderror"
                                    value="{{ old('subject') }}">
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-4">
                                <textarea cols="30" name="message" rows="3"
                                    class="form-control form-control-lg @error('message')
                                    is-invalid
                                @enderror"
                                    value="{{ old('message') }}" placeholder="Message"></textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <button class="btn btn-cot btn-lg w-100 text-white" id="contact-btn">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
