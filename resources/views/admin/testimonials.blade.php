@extends('layouts.admin-2')


@section('content-2')
    <div class="container">
        <div class="section-title">
            <h1>testimonials</h1>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>photo</th>
                        <th>name</th>
                        <th>testimonial</th>
                        <th>action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($testimonials as $id => $testimonial)
                        <tr class="align-items-center">
                            <td>{{ ++$id }}</td>
                            <td>
                                <a href="/storage/{{ $testimonial->photo }}" target="_blank" data-bs-toggle="tooltip"
                                    title="Click to view photo">
                                    <img src="/storage/{{ $testimonial->photo }}" alt="{{ $testimonial->name }}"
                                        class="square-photo">
                                </a>
                            </td>
                            <td>{{ $testimonial->name }}</td>
                            <td class="text-truncate">{{ substr($testimonial->description, 0, 50) }}...</td>
                            <td>
                                <form action="{{ route('admin-testimonial-delete', ['id' => $testimonial->id]) }}"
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
            {{ $testimonials->links() }}
        </div>
    </div>
@endsection
