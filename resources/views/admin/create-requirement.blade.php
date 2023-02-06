@extends('layouts.admin-2')

@section('content-2')
    <div class="container shadow-lg py-3" style="margin-top:-1rem">
        <div class="row">
            <div class="col-lg-10 offset-lg-1">
                <div class="section-title">
                    <h1>upload requirement</h1>
                </div>
                <form action="{{ route('admin-communique') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Concour Communique <small class="text-muted">(Type: PDF)</small></label>
                        <div class="input-group">
                            <input
                                class="form-control @error('communique')
                        is-invalid
                    @enderror"
                                name="communique" value="{{ old('communique') }}" type="file" id="formFile">
                            <button type="submit" class="btn btn-cot" type="button">Update</button>
                            @error('communique')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-text">Whenever a new one is uploaded, it updates the current version.</div>
                    </div>
                </form>
                <form action="{{ route('admin-calendar') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">UB Calendar <small class="text-muted">(Type: PDF)</small></label>
                        <div class="input-group">
                            <input
                                class="form-control @error('ub_calendar')
                        is-invalid
                    @enderror"
                                name="ub_calendar" value="{{ old('ub_calendar') }}" type="file" id="formFile">
                            <button type="submit" class="btn btn-cot" type="button">Update</button>
                            @error('ub_calendar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-text">Whenever a new one is uploaded, it updates the current version.</div>
                    </div>
                </form>
                <hr>
                <form action="{{ route('admin-requirement-create') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-7 order-2 order-md-1">
                            <div class="mb-3">
                                <label class="form-label">Level <span class="text-danger">*</span></label>
                                <select value="{{ old('class') }}" name="class"
                                    class="form-select text-capitalize @error('class')
                                    is-invalid
                                @enderror">
                                    <option value="">Choose...</option>
                                    @foreach ($classes as $class)
                                        <option value="{{ $class }}" {{ $class == old('class') ? 'selected' : '' }}>
                                            {{ $class }}</option>
                                    @endforeach
                                </select>
                                @error('class')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Department <span class="text-danger">*</span></label>
                                <select value="{{ old('department') }}" name="department"
                                    class="form-select text-capitalize @error('department')
                                    is-invalid
                                @enderror">
                                    <option value="">Choose...</option>
                                    @foreach ($depts as $department)
                                        <option value="{{ $department }}"
                                            {{ $department == old('department') ? 'selected' : '' }}>
                                            {{ $department }}</option>
                                    @endforeach
                                </select>
                                @error('department')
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
                        <button type="submit" class="btn btn-cot-2 btn-lg">Create Now</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
