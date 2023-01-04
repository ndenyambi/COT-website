@extends('layouts.app')

@section('content')
    <!-- Signin -->
    @include('components.signin')

    <!-- Comment modal -->
    @auth
        @include('components.modal', [
            'mainBtnText' => 'post comment',
            'title' => 'Write a comment',
            'id' => $news->id,
        ])
    @endauth

    <section id="news" class="single-news my-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h1>{{ $news->title }}</h1>
                        </div>
                        <img src="/storage/{{ $news->photo }}" alt="{{ $news->title }}" class="card-img-top w-100 h-100">
                        <div class="news-info d-flex justify-content-between align-items-center py-2 px-5">
                            <div><i class="far fa-clock"></i> {{ $news->created_at->diffForHumans() }}</div>
                            <div class="d-flex align-content-center">
                                <div class="me-4" data-bs-toggle="tooltip" title="Click to like and unlike"
                                    style="cursor: pointer;" onclick="like({{ $news->id }}, {{ Auth::check() }})">
                                    <i class="{{ $liked ? 'fas' : 'far' }} fa-thumbs-up" id="like-{{ $news->id }}"></i>
                                    <span id="like-count-{{ $news->id }}">{{ $news->likes()->count() }}</span>
                                </div>
                                <div>
                                    <i class="far fa-comment"></i>
                                    <span id="count-my-comments">{{ $news->comments()->count() }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body news-body">
                            {!! $news->body !!}
                        </div>
                    </div>
                    <div class="text-end mt-3">
                        <button class="btn btn-cot" data-bs-toggle="tooltip" title="Click this button to add a comment"
                            onclick="openCommentModal({{ Auth::check() }})">
                            Add a comment
                        </button>
                    </div>

                    <!-- Comments -->
                    <div id="comments">
                        @foreach ($comments as $c)
                            <div class="mb-3 comment">
                                <div class="d-flex">
                                    <img src="/storage/{{ $c->user()->first()->photo }}" alt="{{ config('app.name') }}">
                                    <div class="ms-3">
                                        <h4>{{ $c->user()->first()->name }}</h4>
                                        <div class="ago"><small>{{ $c->created_at->diffForHumans() }}</small></div>
                                        <p>{{ $c->comment }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    {{ $comments->links() }}
                    <!-- End of pagination -->
                </div>
                <div class="col-lg-4">
                    @include('components.sidebar', ['latest_news' => $latest_news])
                </div>
            </div>
        </div>
    </section>
@endsection
