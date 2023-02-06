@extends('layouts.admin-2')

@section('content-2')
    <div class="container shadow-lg py-3" style="margin-top:-1rem">
        <div class="row">
            <div class="col-lg-10 offset-lg-1">
                <div class="section-title">
                    <h1>create Developer</h1>
                </div>
                <form action="{{ route('admin-developer-create') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-7 order-2 order-md-1">
                            <div class="mb-3">
                                <label class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" value="{{ old('name') }}" name="name"
                                    placeholder="Developer Name"
                                    class="form-control @error('name')
                                    is-invalid
                                @enderror">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Slogan <span class="text-danger">*</span></label>
                                <input type="text" value="{{ old('slogan') }}" name="slogan"
                                    placeholder="Developer slogan"
                                    class="form-control @error('slogan')
                                    is-invalid
                                @enderror">
                                @error('slogan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Short Description <span class="text-danger">*</span></label>
                                <textarea name="description" cols="30" rows="4" placeholder="Write here..."
                                    class="form-control @error('description')
                                is-invalid
                            @enderror">{{ old('description') }}</textarea>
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
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Github</label>
                                <input type="url" value="{{ old('github') }}" name="github"
                                    placeholder="https://github.com/username"
                                    class="form-control @error('github')
                                    is-invalid
                                @enderror">
                                @error('github')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">LinkedIn</label>
                                <input type="url" value="{{ old('linkedin') }}" name="linkedin"
                                    placeholder="https://linkedin.com/username"
                                    class="form-control @error('linkedin')
                                    is-invalid
                                @enderror">
                                @error('linkedin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="text" value="{{ old('email') }}" name="email"
                                    placeholder="example@gmail.com"
                                    class="form-control @error('email')
                                    is-invalid
                                @enderror">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">WhatsApp Link</label>
                                <input type="url" value="{{ old('whatsapp') }}" name="whatsapp"
                                    placeholder="https://chat.whatsapp.com/xtlyus"
                                    class="form-control @error('whatsapp')
                                    is-invalid
                                @enderror">
                                @error('whatsapp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">WhatsApp N<sup>o</sup></label>
                                <input type="tel" value="{{ old('whatsapp_num') }}" name="whatsapp_num"
                                    placeholder="(+237) 678-909-876"
                                    class="form-control @error('whatsapp_num')
                                    is-invalid
                                @enderror">
                                @error('whatsapp_num')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Phone N<sup>o</sup></label>
                                <input type="tel" value="{{ old('phone') }}" name="phone"
                                    placeholder="(+237) 678-909-876"
                                    class="form-control @error('phone')
                                    is-invalid
                                @enderror">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-cot-2 btn-lg">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
