@extends('layouts.admin-2')


@section('content-2')
    <div class="container">
        <div class="section-title">
            <h1>Courses Taught</h1>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>code</th>
                        <th>title</th>
                        <th>CV</th>
                        <th>master</th>
                        <th>level</th>
                        <th>semester</th>
                        <th>option</th>
                        <th>action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($courses as $id => $course)
                        <tr class="align-items-center">
                            <td>{{ ++$id }}</td>
                            <td>{{ $course->code }}</td>
                            <td>{{ $course->title }}</td>
                            <td>{{ $course->credit_value }}</td>
                            <td>{{ $course->master }}</td>
                            <td>{{ $course->level }}</td>
                            <td>{{ $course->semester }}</td>
                            <td>{{ $course->option }}</td>
                            <td>
                                <form action="{{ route('admin-course-delete', ['id' => $course->id]) }}" method="post">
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
            {{ $courses->links() }}
        </div>
    </div>
@endsection
