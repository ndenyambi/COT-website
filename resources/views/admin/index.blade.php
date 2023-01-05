@extends('layouts.admin')

@section('content')
    <div id="login-form" class="login-form">
        <div class="container">
            <div class="row">
                <div class=" col-md-6 offset-md-3 col-lg-4 offset-lg-4">
                    <div class="card">
                        <div class="card-header text-center">
                            <img src="/storage/img/cot.png" alt="{{ config('app.name') }}" class="logo">
                            <h1>college of technology</h1>
                            <p>admin login</p>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin-index') }}" method="POST" id="admin-form">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">username</label>
                                    <div class="input-group">
                                        <div class="input-group-text">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <input type="text"
                                            class="form-control @error('name')
                                            is-invalid
                                        @enderror"
                                            name="name" value="{{ old('name') }}" placeholder="Username">
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">password</label>
                                    <div class="input-group">
                                        <div class="input-group-text">
                                            <i class="fas fa-lock"></i>
                                        </div>
                                        <input type="password"
                                            class="form-control @error('password')
                                        is-invalid
                                    @enderror"
                                            name="password" placeholder="Password">
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <button class="btn btn-cot text-capitalize w-100" id="login-btn"
                                    type="submit">login</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
