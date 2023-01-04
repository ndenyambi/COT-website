@extends('layouts.admin-2')


@section('content-2')
    <div class="container">
        <div class="section-title">
            <h1>COT staffs</h1>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>photo</th>
                        <th>name</th>
                        <th>post</th>
                        <th>action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($staffs as $id => $staff)
                        <tr class="align-items-center">
                            <td>{{ ++$id }}</td>
                            <td>
                                <a href="/storage/{{ $staff->photo }}" target="_blank" data-bs-toggle="tooltip"
                                    title="Click to view photo">
                                    <img src="/storage/{{ $staff->photo }}" alt="{{ $staff->name }}" class="square-photo">
                                </a>
                            </td>
                            <td>{{ $staff->name }}</td>
                            <td>{{ $staff->post }}</td>
                            <td>
                                <form action="{{ route('admin-staff-delete', ['id' => $staff->id]) }}" method="post">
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
            {{ $staffs->links() }}
        </div>
    </div>
@endsection
