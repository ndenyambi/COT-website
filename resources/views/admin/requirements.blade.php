@extends('layouts.admin-2')


@section('content-2')
    <div class="container">
        <div class="section-title">
            <h1>UB calendar</h1>
        </div>
        @if ($calendar)
            <div class="d-flex align-items-center">
                <a href="/storage/{{ $calendar->ub_calendar }}" target="_blank" class="btn btn-cot">
                    <i class="fas fa-eye"></i>
                    <span class="ms-1">Preview Calendar</span>
                </a>
                <form action="{{ route('admin-calendar-delete', ['id' => $calendar->id]) }}" method="post">
                    @method('DELETE')
                    @csrf
                    <button type="submit" class="btn btn-danger ms-4">
                        <i class="fas fa-trash"></i>
                        <span class="ms-1">Delete Calendar</span>
                    </button>
                </form>
            </div>
        @else
            <div class="alert alert-info">Calendar hasn't been uploaded.</div>
        @endif
        <hr>
        <div class="section-title">
            <h1>timetables</h1>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>photo</th>
                        <th>level</th>
                        <th>department</th>
                        <th>action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($requirements as $id => $requirement)
                        <tr class="align-items-center">
                            <td>{{ ++$id }}</td>
                            <td>
                                <a href="/storage/{{ $requirement->photo }}" target="_blank" data-bs-toggle="tooltip"
                                    title="Click to view photo">
                                    <img src="/storage/{{ $requirement->photo }}" alt="{{ $requirement->name }}"
                                        class="square-photo">
                                </a>
                            </td>
                            <td>{{ $requirement->class }}</td>
                            <td>{{ $requirement->department }}</td>
                            <td>
                                <form action="{{ route('admin-requirement-delete', ['id' => $requirement->id]) }}"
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
            {{ $requirements->links() }}
        </div>
    </div>
@endsection
