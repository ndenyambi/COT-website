@extends('layouts.admin-2')

@section('content-2')
    <div class="container shadow-lg py-3" style="margin-top:-1rem">
        <div class="row">
            <div class="col-lg-10 offset-lg-1">
                <div class="section-title">
                    <h1>upload option's info</h1>
                </div>
                <form action="{{ route('admin-department-option-create') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Name <span class="text-danger">*</span></label>
                                <select value="{{ old('name') }}" name="name"
                                    class="form-select text-capitalize @error('name')
                                        is-invalid
                                    @enderror">
                                    <option value="">Choose...</option>
                                    @foreach ($options as $option)
                                        <option value="{{ $option }}" {{ $option == old('name') ? 'selected' : '' }}>
                                            {{ $option }}</option>
                                    @endforeach
                                </select>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label">Department <span class="text-danger">*</span></label>
                                <select value="{{ old('department_id') }}" name="department_id"
                                    class="form-select text-capitalize @error('department_id')
                                        is-invalid
                                    @enderror">
                                    <option value="">Choose...</option>
                                    @foreach ($depts as $dept)
                                        <option value="{{ $dept->id }}"
                                            {{ $dept->id == old('department_id') ? 'selected' : '' }}>
                                            {{ $dept->name }} - {{ $dept->type }}</option>
                                    @endforeach
                                </select>
                                @error('department_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Degree Acquired <span class="text-danger">*</span></label>
                        <select value="{{ old('degree') }}" name="degree"
                            class="form-select text-capitalize @error('degree')
                                is-invalid
                            @enderror">
                            <option value="">Choose...</option>
                            @foreach ($degrees as $degree)
                                <option value="{{ $degree }}" {{ $degree == old('degree') ? 'selected' : '' }}>
                                    {{ $degree }}</option>
                            @endforeach
                        </select>
                        @error('degree')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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
                        <label class="form-label">Objectives <span class="text-danger">*</span></label>
                        <textarea name="objectives" cols="30" rows="3" placeholder="Separate each objective with a |"
                            class="form-control @error('objectives')
                                is-invalid
                            @enderror"
                            rows="4">{{ old('objectives') }}</textarea>
                        @error('objectives')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Skills Acquired <span class="text-danger">*</span></label>
                        <textarea name="skills" cols="30" rows="3" placeholder="Separate each skill with a |"
                            class="form-control @error('skills')
                        is-invalid
                    @enderror"
                            rows="4">{{ old('skills') }}</textarea>
                        @error('skills')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Employment Opportunities <span class="text-danger">*</span></label>
                        <textarea name="opportunities" cols="30" rows="3" placeholder="Separate each opportunity with a |"
                            class="form-control @error('opportunities')
                        is-invalid
                    @enderror"
                            rows="4">{{ old('opportunities') }}</textarea>
                        @error('opportunities')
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
