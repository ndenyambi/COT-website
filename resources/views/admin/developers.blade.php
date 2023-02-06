@extends('layouts.admin-2')


@section('content-2')
    <div class="container">
        <div class="section-title">
            <h1>developers</h1>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>photo</th>
                        <th>name</th>
                        <th>slogan</th>
                        <th>action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($developers as $id => $developer)
                        <tr class="align-items-center">
                            <td>{{ ++$id }}</td>
                            <td>
                                <a href="/storage/{{ $developer->photo }}" target="_blank" data-bs-toggle="tooltip"
                                    title="Click to view photo">
                                    <img src="/storage/{{ $developer->photo }}" alt="{{ $developer->name }}"
                                        class="square-photo">
                                </a>
                            </td>
                            <td>{{ $developer->name }}</td>
                            <td class="text-truncate">{{ $developer->slogan }}</td>
                            <td>
                                <form action="{{ route('admin-developer-delete', ['id' => $developer->id]) }}"
                                    method="post">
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
            {{ $developers->links() }}
        </div>
    </div>
@endsection
