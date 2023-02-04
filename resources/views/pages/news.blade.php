@extends('layouts.app')

@section('content')
    <!-- Signin -->
    @include('components.signin')

    @include('components.jumbo', ['title' => 'news'])
    <section id="news" class="my-5">
        <div class="container">
            @if ($news->count() <= 0 && !request()->query->has('search'))
                <div class="alert alert-info text-center">
                    There are no news available at the moment; please check again later.
                </div>
            @else
                <div class="row">
                    <div class="col-lg-8">
                        @if ($news->count() > 0)
                            <!-- One news post -->
                            @foreach ($news as $n)
                                <div class="card news-card mb-3">
                                    <div class="row g-0">
                                        <div class="col-md-4">
                                            <img src="/storage/{{ $n->photo }}"
                                                class="img-fluid rounded-start h-100 w-100" alt="{{ $n->title }}">
                                        </div>
                                        <div class="col-md-8">
                                            <div class="card-body news-cbody w-100 h-100">
                                                <h5 class="card-title">
                                                    <a
                                                        href="{{ route('single-news', ['title' => str_replace(' ', '-', $n->title)]) }}">
                                                        {{ $n->title }}
                                                    </a>
                                                </h5>
                                                <p class="card-text">{{ $n->sub_text }}...</p>
                                                <div class="to-bottom">
                                                    <hr>
                                                    <div
                                                        class="card-text fw-bold d-flex justify-content-between align-items-center likes-comments">
                                                        <div><small>{{ $n->created_at->diffForHumans() }}</small></div>
                                                        <div class="d-flex align-content-center">
                                                            <div class="me-4" style="cursor:pointer"
                                                                data-bs-toggle="tooltip" title="Click to like and unlike"
                                                                onclick="like({{ $n->id }}, {{ Auth::check() }})">
                                                                <small>
                                                                    <i class="{{ $n->liked ? 'fas' : 'far' }} fa-thumbs-up"
                                                                        id="like-{{ $n->id }}"></i></small>
                                                                <span
                                                                    id="like-count-{{ $n->id }}">{{ $n->likes()->count() }}</span>
                                                            </div>
                                                            <div>
                                                                <small><i class="far fa-comment"></i></small>
                                                                <span>{{ $n->comments()->count() }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            <!-- Pagination -->
                            {{ $news->links() }}
                            <!-- End of pagination -->
                        @else
                            <div class="alert alert-info text-center">
                                There are no news for the search
                                <strong>{{ request()->query('search') }}</strong>
                            </div>
                        @endif
                    </div>
                    <div class="col-lg-4">
                        @include('components.sidebar', ['latest_news' => $latest_news])
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
