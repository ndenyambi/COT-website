@extends('layouts.admin-2')


@section('content-2')
    <div class="container">
        <div class="section-title">
            <h1>News Posts</h1>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>photo</th>
                        <th>title</th>
                        <th>likes</th>
                        <th>comments</th>
                        <th>action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($news as $id => $new)
                        <tr class="align-items-center">
                            <td>{{ ++$id }}</td>
                            <td>
                                <a href="/storage/{{ $new->photo }}" target="_blank" data-bs-toggle="tooltip"
                                    title="Click to view photo">
                                    <img src="/storage/{{ $new->photo }}" alt="{{ $new->name }}" class="square-photo">
                                </a>
                            </td>
                            <td>{{ $new->title }}</td>
                            <td>{{ $new->likes()->count() }}</td>
                            <td>{{ $new->comments()->count() }}</td>
                            <td>
                                <form action="{{ route('admin-news-delete', ['id' => $new->id]) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                        <span class="ms-1">Delete</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $news->links() }}
        </div>
    </div>
@endsection
