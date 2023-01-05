@extends('layouts.admin-2')

@section('content-2')
    <div class="container shadow-lg py-3" style="margin-top:-1rem">
        <div class="row">
            <div class="col-lg-10 offset-lg-1">
                <div class="section-title">
                    <h1>create FAQ</h1>
                </div>
                <form action="{{ route('admin-faq-create') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" value="{{ old('title') }}" name="title" placeholder="Title"
                            class="form-control @error('title')
                                    is-invalid
                                @enderror">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea name="description" cols="30" rows="7" placeholder="Write here..."
                            class="form-control @error('description')
                                is-invalid
                            @enderror"
                            rows="4">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <button type="submit" class="btn btn-cot-2 btn-lg">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
