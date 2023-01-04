@extends('layouts.app')

@section('content')
    @include('components.jumbo', ['title' => 'our staffs'])
    <!-- Our staffs -->

    <section id="staffs" class="staff-all my-5 py-5">
        <div class="container">
            <div class="row">
                @if ($staffs->count() > 0)
                    @foreach ($staffs as $staff)
                        <div class="col-sm-6 col-lg-3">
                            <div class="member shadow-lg">
                                <img src="/storage/{{ $staff->photo }}" alt="{{ $staff->name }}" class="img-fluid">
                                <div class="info p-2">
                                    <h5><a href="{{ route('staff', ['name' => str_replace(' ', '-', $staff->name)]) }}">
                                            {{ $staff->name }}
                                        </a></h5>
                                    <p>{{ $staff->post }}</p>
                                    <div class="icons d-flex justify-content-around">
                                        <a href="{{ $staff->facebook }}" target="_blank"><i
                                                class="fab fa-facebook-f"></i></a>
                                        <a href="{{ $staff->twitter }}" target="_blank"><i class="fab fa-twitter"></i></a>
                                        <a href="{{ $staff->linkedin }}" target="_blank"><i
                                                class="fab fa-linkedin-in"></i></a>
                                        <a href="{{ $staff->instagram }}" target="_blank"><i
                                                class="fab fa-instagram"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="alert alert-info text-center">
                        No staffs are available now; please check again later.
                    </div>
                @endif
                <!-- Pagination -->
                {{ $staffs->links() }}
                <!-- End of pagination -->
            </div>
    </section>
    <!-- End of our staffs -->
@endsection
