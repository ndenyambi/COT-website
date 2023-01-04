@extends('layouts.admin-2')

@section('content-2')
    <div class="container shadow-lg py-3" style="margin-top:-1rem">
        <div class="row">
            <div class="col-lg-10 offset-lg-1">
                <div class="section-title">
                    <h1>create achievement</h1>
                </div>
                <form action="{{ route('admin-achievement-create') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-7 order-2 order-md-1">
                            <div class="mb-3">
                                <label class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" value="{{ old('name') }}" name="name"
                                    placeholder="Title of the Achivement/Project"
                                    class="form-control @error('name')
                                    is-invalid
                                @enderror">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description <span class="text-danger">*</span></label>
                                <textarea name="description" cols="30" rows="8" placeholder="Write here..."
                                    class="form-control @error('description')
                                is-invalid
                            @enderror"
                                    rows="4">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-5 mb-3 order-1 order-md-2">
                            <!--Photo-->
                            <img src="/storage/img/empty.jpg" id="photoImg" alt="{{ config('app.name') }}"
                                class="img-fluid w-100">
                            <button class="btn btn-cot-2 w-100" type="button" id="photoBtn">
                                <i class="fas fa-cloud-upload-alt"></i>
                                Upload Photo <span class="text-danger">*</span>
                            </button>
                            <input type="file" id="photoInput" name="photo" hidden>
                            @error('photo')
                                <div class="text-danger text-center mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-cot-2 btn-lg">Create Achievement</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
