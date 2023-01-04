@extends('layouts.admin-2')


@section('content-2')
    <div class="container">
        <div class="section-title">
            <h1>exco members</h1>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>photo</th>
                        <th>name</th>
                        <th>post</th>
                        <th>type</th>
                        <th>academic year</th>
                        <th>action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($excos as $id => $exco)
                        <tr class="align-items-center">
                            <td>{{ ++$id }}</td>
                            <td>
                                <a href="/storage/{{ $exco->photo }}" target="_blank" data-bs-toggle="tooltip"
                                    title="Click to view photo">
                                    <img src="/storage/{{ $exco->photo }}" alt="{{ $exco->name }}" class="square-photo">
                                </a>
                            </td>
                            <td>{{ $exco->name }}</td>
                            <td>{{ $exco->post }}</td>
                            <td>{{ $exco->type }}</td>
                            <td>{{ $exco->academic_year }}</td>
                            <td>
                                <form action="{{ route('admin-exco-delete', ['id' => $exco->id]) }}" method="post">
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
            {{ $excos->links() }}
        </div>
    </div>
@endsection
