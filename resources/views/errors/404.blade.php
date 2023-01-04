@extends('layouts.app')

@section('content')
    @include('components.jumbo', ['title' => 'not found'])
    <div class="not-found my-5">
        <div class="container">
            <h2>
                <div class="text-center">
                    We can't seem to locate the page you're looking for. This may be to any of the
                    following reasons:
                </div>
                <ul class="list-group list-group-flush list-group-numbered">
                    <li class="list-group-item">The resource may have been moved to a new page.</li>
                    <li class="list-group-item">
                        The link may be a broken one. Please copy the original link and try again.
                    </li>
                </ul>
            </h2>
            <div class="text-center">
                <a href="{{ route('index') }}" class="btn btn-lg btn-cot">
                    <i class="fas fa-home"></i>
                    Go to homepage
                </a>
            </div>
        </div>
    </div>
@endsection
