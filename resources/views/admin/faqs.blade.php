@extends('layouts.admin-2')


@section('content-2')
    <div class="container">
        <div class="section-title">
            <h1>frequently asked questions</h1>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>title</th>
                        <th>action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($faqs as $id => $faq)
                        <tr class="align-items-center">
                            <td>{{ ++$id }}</td>
                            <td>{{ $faq->title }}</td>
                            <td>
                                <form action="{{ route('admin-faq-delete', ['id' => $faq->id]) }}" method="post">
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
            {{ $faqs->links() }}
        </div>
    </div>
@endsection
