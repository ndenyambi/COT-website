@extends('layouts.admin-2')

@section('content-2')
    <div class="container shadow-lg py-3" style="margin-top:-1rem">
        <div class="row">
            <div class="col-lg-10 offset-lg-1">
                <div class="section-title">
                    <h1>upload staff's info</h1>
                </div>
                <form action="{{ route('admin-staff-create') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-7 order-2 order-md-1">
                            <div class="mb-3">
                                <label class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" value="{{ old('name') }}" name="name" placeholder="Staff Name"
                                    class="form-control @error('name')
                                    is-invalid
                                @enderror">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Post <span class="text-danger">*</span></label>
                                <input type="text" name="post" value="{{ old('post') }}" placeholder="Staff Post"
                                    class="form-control @error('post')
                                    is-invalid
                                @enderror">
                                @error('post')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Short Description <span class="text-danger">*</span></label>
                                <textarea name="description" cols="30" placeholder="Write here..."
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

                    {{-- Professional skills --}}
                    <div class="mb-3">
                        <label class="form-label">Professional Skills <span class="text-danger">*</span>
                            <small class="text-muted">(You can add as may as possible)</small>
                        </label>
                        <div class="row">
                            <div class="col-8">
                                <input type="text" id="skill-title" placeholder="Title (E.g. Web development)"
                                    class="form-control @if (session('error')) is-invalid @endif">
                                <div class="invalid-feedback" id="st-message">
                                    {{ session('error') ? 'the title is required.' : '' }}
                                </div>
                            </div>
                            <div class="col-4">
                                <input type="number" id="skill-percentage" placeholder="Percentage (E.g. 80%)"
                                    class="form-control @if (session('error')) is-invalid @endif">
                                <div class="invalid-feedback" id="sp-message">
                                    {{ session('error') ? 'The percentage is required.' : '' }}
                                </div>
                            </div>
                        </div>
                        <div class="text-end mt-2">
                            <button class="btn btn-cot-2" onclick="createSkill()" type="button" id="skill-btn">
                                <i class="fas fa-pencil-alt"></i>
                                <span>Add</span>
                            </button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="text" name="email" value="{{ old('email') }}" placeholder="Staff Email"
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
                                <label class="form-label">Phone <span class="text-danger">*</span></label>
                                <input type="text" name="phone_number" value="{{ old('phone_number') }}"
                                    placeholder="Staff Phone Number"
                                    class="form-control @error('phone_number')
                                        is-invalid
                                    @enderror">
                                @error('phone_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label class="form-label">Social Media Links</label>
                        <div class="mb-3">
                            <input type="text" name="facebook" value="{{ old('facebook') }}"
                                placeholder="Facebook Link"
                                class="form-control @error('facebook')
                                is-invalid
                            @enderror">
                            @error('facebook')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <input type="text" name="twitter" value="{{ old('twitter') }}"
                                placeholder="Twitter Link"
                                class="form-control @error('twitter')
                            is-invalid
                        @enderror">
                            @error('twitter')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <input type="text" name="linkedin" value="{{ old('linkedin') }}"
                                placeholder="Linkedin Link"
                                class="form-control @error('linkedin')
                            is-invalid
                        @enderror">
                            @error('linkedin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <input type="text" name="instagram" value="{{ old('instagram') }}"
                                placeholder="Instagram Link"
                                class="form-control @error('instagram')
                            is-invalid
                        @enderror">
                            @error('instagram')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Degrees Acquired <span class="text-danger">*</span></label>
                        <textarea name="degrees" placeholder="Separate each degree with a |" cols="30"
                            class="form-control @error('degrees')
                                is-invalid
                            @enderror"
                            rows="5">{{ old('degrees') }}</textarea>
                        @error('degrees')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Courses Taught</label>
                        <textarea name="courses" placeholder="Separate each course with a |" cols="30"
                            class="form-control @error('courses')
                                is-invalid
                            @enderror"
                            rows="5">{{ old('courses') }}</textarea>
                        @error('courses')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Biography <span class="text-danger">*</span></label>
                        <textarea name="biography"
                            placeholder="Staff's Biography (You can write html code in here for the proper displaying of the staff's biography to the users.)"
                            cols="30"
                            class="form-control @error('biography')
                                is-invalid
                            @enderror"
                            rows="10">{{ old('biography') }}</textarea>
                        @error('biography')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- Books and publications --}}
                    <div class="mb-3">
                        <label class="form-label">Books and Publications
                            <small class="text-muted">(You can add as may as possible)</small>
                        </label>
                        <div class="row">
                            <div class="col-6">
                                <input type="text" id="book-publication" placeholder="Book or Publication Title"
                                    class="form-control">
                                <div class="invalid-feedback" id="bp-message"></div>
                            </div>
                            <div class="col-6">
                                <input type="url" id="book-publication-link" placeholder="Link to the resource"
                                    class="form-control">
                                <div class="invalid-feedback" id="l-message"></div>
                            </div>
                        </div>
                        <div class="text-end mt-2">
                            <button class="btn btn-cot-2" onclick="createBookOrPublication()" type="button"
                                id="book-publication-btn">
                                <i class="fas fa-pencil-alt"></i>
                                <span>Add</span>
                            </button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Conferences and Submits</label>
                        <textarea name="conferences_submits" placeholder="Separate each conference or submit with a |" cols="30"
                            class="form-control @error('conferences_submits')
                                is-invalid
                            @enderror"
                            rows="5">{{ old('conferences_submits') }}</textarea>
                        @error('conferences_submits')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Certifications and Trainings</label>
                        <textarea name="certifications_trainings" placeholder="Separate each certification or training with a |"
                            cols="30"
                            class="form-control @error('certifications_trainings')
                                is-invalid
                            @enderror"
                            rows="5">{{ old('certifications_trainings') }}</textarea>
                        @error('certifications_trainings')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Distinctions</label>
                        <textarea name="distinctions" placeholder="Separate each distinction with a |" cols="30"
                            class="form-control @error('distinctions')
                                is-invalid
                            @enderror"
                            rows="5">{{ old('distinctions') }}</textarea>
                        @error('distinctions')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-cot-2 btn-lg w-100">Create Staff</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
