@extends('layouts.admin-2')

@section('content-2')
    <div class="container shadow-lg py-3" style="margin-top:-1rem">
        <div class="row">
            <div class="col-lg-10 offset-lg-1">
                <div class="section-title">
                    <h1>upload exco info</h1>
                </div>
                <form action="{{ route('admin-exco-create') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-7 order-2 order-md-1">
                            <div class="mb-3">
                                <label class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" value="{{ old('name') }}" name="name" placeholder="Name"
                                    class="form-control @error('name')
                                    is-invalid
                                @enderror">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Post <span class="text-danger">*</span></label>
                                <select value="{{ old('post') }}" name="post"
                                    class="form-select text-capitalize @error('post')
                                    is-invalid
                                @enderror">
                                    <option value="">Choose...</option>
                                    @foreach ($posts as $post)
                                        <option value="{{ $post }}" {{ $post == old('post') ? 'selected' : '' }}>
                                            {{ $post }}</option>
                                    @endforeach
                                </select>
                                @error('post')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Type <span class="text-danger">*</span></label>
                                <select value="{{ old('type') }}" name="type"
                                    class="form-select text-capitalize @error('type')
                                    is-invalid
                                @enderror">
                                    <option value="">Choose...</option>
                                    @foreach ($types as $id => $type)
                                        <option value="{{ $type }}" {{ $type == old('type') ? 'selected' : '' }}>
                                            {{ $type }}</option>
                                    @endforeach
                                </select>
                                @error('post')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Academic Years <span class="text-danger">*</span></label>
                                <select value="{{ old('academic_year') }}" name="academic_year"
                                    class="form-select text-capitalize @error('academic_year')
                                    is-invalid
                                @enderror">
                                    <option value="">Choose...</option>
                                    @foreach ($years as $year)
                                        <option value="{{ $year }}"
                                            {{ $year == old('academic_year') ? 'selected' : '' }}>{{ $year }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('academic_year')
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
                        <button type="submit" class="btn btn-cot-2 btn-lg">Upload Now</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
