@extends('layouts.admin-2')

@section('content-2')
    <div class="container shadow-lg py-3" style="margin-top:-1rem">
        <div class="row">
            <div class="col-lg-10 offset-lg-1">
                <div class="section-title">
                    <h1>Upload department info</h1>
                </div>
                <form action="{{ route('admin-department-create') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-7 order-2 order-md-1">
                            <div class="mb-3">
                                <label class="form-label">Name <span class="text-danger">*</span></label>
                                <select value="{{ old('name') }}" name="name"
                                    class="form-select text-capitalize @error('name')
                                    is-invalid
                                @enderror">
                                    <option value="">Choose...</option>
                                    @foreach ($depts as $department)
                                        <option value="{{ $department }}"
                                            {{ $department == old('name') ? 'selected' : '' }}>
                                            {{ $department }}</option>
                                    @endforeach
                                </select>
                                @error('name')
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
                                    @foreach ($types as $type)
                                        <option value="{{ $type }}" {{ $type == old('type') ? 'selected' : '' }}>
                                            {{ $type }}</option>
                                    @endforeach
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Qualification <span class="text-danger">*</span></label>
                                <select value="{{ old('qualification') }}" name="qualification"
                                    class="form-select text-capitalize @error('qualification')
                                    is-invalid
                                @enderror">
                                    <option value="">Choose...</option>
                                    @foreach ($qualifications as $qualification)
                                        <option value="{{ $qualification }}"
                                            {{ $qualification == old('qualification') ? 'selected' : '' }}>
                                            {{ $qualification }}</option>
                                    @endforeach
                                </select>
                                @error('qualification')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Entry Requirements <span class="text-danger">*</span></label>
                                <textarea name="entry_requirements" cols="30" rows="3" placeholder="Separate each entry requirement with a |"
                                    class="form-control @error('entry_requirements')
                                is-invalid
                            @enderror"
                                    rows="4">{{ old('entry_requirements') }}</textarea>
                                @error('entry_requirements')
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
                        <label class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea name="description" cols="30" rows="5" placeholder="Write here..."
                            class="form-control @error('description')
                        is-invalid
                    @enderror"
                            rows="4">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Graduation Requirements <span class="text-danger">*</span></label>
                        <textarea name="graduation_requirements" cols="30" rows="3"
                            placeholder="Separate each graduation requirement with a |"
                            class="form-control @error('graduation_requirements')
                        is-invalid
                    @enderror"
                            rows="4">{{ old('graduation_requirements') }}</textarea>
                        @error('graduation_requirements')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-cot-2 btn-lg text-capitalize">upload now</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
