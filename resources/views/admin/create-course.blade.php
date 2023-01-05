@extends('layouts.admin-2')

@section('content-2')
    <div class="container shadow-lg py-3" style="margin-top:-1rem">
        <div class="row">
            <div class="col-lg-10 offset-lg-1">
                <div class="section-title">
                    <h1>upload course</h1>
                </div>
                <form action="{{ route('admin-course-create') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Course Code <span class="text-danger">*</span></label>
                                <input value="{{ old('code') }}" name="code" autocomplete="off"
                                    class="form-control text-capitalize @error('code')
                                        is-invalid
                                    @enderror">
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Course Title <span class="text-danger">*</span></label>
                                <input value="{{ old('title') }}" name="title" autocomplete="off"
                                    class="form-control text-capitalize @error('title')
                                        is-invalid
                                    @enderror">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">CV <span class="text-danger">*</span></label>
                                <select value="{{ old('credit_value') }}" name="credit_value"
                                    class="form-select text-capitalize @error('credit_value')
                                        is-invalid
                                    @enderror">
                                    <option value="">Choose...</option>
                                    @foreach ($nums as $num)
                                        <option value="{{ $num }}"
                                            {{ $num == old('credit_value') ? 'selected' : '' }}>
                                            {{ $num }}</option>
                                    @endforeach
                                </select>
                                @error('credit_value')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-9">
                            <div class="mb-3">
                                <label class="form-label">Course Master <span class="text-danger">*</span></label>
                                <input value="{{ old('master') }}" name="master" autocomplete="off"
                                    class="form-control text-capitalize @error('master')
                                        is-invalid
                                    @enderror">
                                @error('master')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Semester <span class="text-danger">*</span></label>
                                <select value="{{ old('semester') }}" name="semester"
                                    class="form-select text-capitalize @error('semester')
                                        is-invalid
                                    @enderror">
                                    <option value="">Choose...</option>
                                    @foreach (['first', 'second'] as $num)
                                        <option value="{{ $num }}"
                                            {{ $num == old('semester') ? 'selected' : '' }}>
                                            {{ $num }} semester</option>
                                    @endforeach
                                </select>
                                @error('semester')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-5">
                            <div class="mb-3">
                                <label class="form-label">Level <span class="text-danger">*</span></label>
                                <select value="{{ old('level') }}" name="level"
                                    class="form-select text-capitalize @error('level')
                                        is-invalid
                                    @enderror">
                                    <option value="">Choose...</option>
                                    @foreach ($levels as $num)
                                        <option value="{{ $num }}" {{ $num == old('level') ? 'selected' : '' }}>
                                            {{ $num }}</option>
                                    @endforeach
                                </select>
                                @error('level')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-7">
                            <div class="mb-3">
                                <label class="form-label">Option <span class="text-danger">*</span></label>
                                <select value="{{ old('option_id') }}" name="option_id"
                                    class="form-select text-capitalize @error('option_id')
                                        is-invalid
                                    @enderror">
                                    <option value="">Choose...</option>
                                    @foreach ($options as $opt)
                                        <option value="{{ $opt->id }}"
                                            {{ $opt->id == old('option_id') ? 'selected' : '' }}>
                                            {{ $opt->name }}</option>
                                    @endforeach
                                </select>
                                @error('option_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                    </div>


                    {{-- <div class="mb-3">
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
                    </div> --}}





                    <div class="mb-3">
                        <button type="submit" class="btn btn-cot-2 btn-lg text-capitalize">upload now</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
