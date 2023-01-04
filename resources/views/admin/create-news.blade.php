@extends('layouts.admin-2')

@section('content-2')
    <div class="container shadow-lg py-3" style="margin-top:-1rem">
        <div class="row">
            <div class="col-lg-10 offset-lg-1">
                <div class="section-title">
                    <h1>create news post</h1>
                </div>
                <form action="{{ route('admin-news-create') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-7 order-2 order-md-1">
                            <div class="mb-3">
                                <label class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" value="{{ old('title') }}" name="title" placeholder="News Title"
                                    class="form-control @error('title')
                                    is-invalid
                                @enderror">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Short Description <span class="text-danger">*</span></label>
                                <textarea name="sub_text" cols="30" rows="7"
                                    placeholder="This is the text that is shown when the post is displayed on the news page. It should be a maximum of 25 words."
                                    class="form-control @error('sub_text')
                                is-invalid
                            @enderror"
                                    rows="4">{{ old('sub_text') }}</textarea>
                                @error('sub_text')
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
                        <label class="form-label">Body <span class="text-danger">*</span></label>
                        <textarea name="body" cols="30" rows="10" id="editor"
                            placeholder="Buid your news post here! You can include videos images and many more by just manipulating the above toolbar."
                            class="form-control @error('body')
                        is-invalid
                    @enderror" rows="4">{{ old('body') }}</textarea>
                        @error('body')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-cot-2 btn-lg">Create Post</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
