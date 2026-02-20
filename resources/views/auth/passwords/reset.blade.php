@extends('layouts.master-without-nav')
@section('title')Reset Password - Ottmind @endsection

@section('content')
@section('body')
<body class="auth-page" style="background-image: url({{URL::asset('assets/images/p-1.png')}}); background-size: cover; background-position: center center;">
@endsection

<div class="container-md">
    <div class="row vh-100 d-flex justify-content-center">
        <div class="col-12 align-self-center">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-4 mx-auto">
                        <div class="card">

                            <div class="card-body p-0 auth-header-box">
                                <div class="text-center p-3">
                                    <img src="{{URL::asset('assets/images/Ottmindlogo.svg')}}" height="50" class="auth-logo">
                                    <h4 class="mt-3 mb-1 fw-semibold text-white font-18">
                                        Reset Password
                                    </h4>
                                    <p class="text-muted mb-0">
                                        Enter your new password below.
                                    </p>
                                </div>
                            </div>

                            <div class="card-body pt-0">
                                <form class="my-4" method="POST" action="{{ route('password.update') }}">
                                    @csrf
                                    <input type="hidden" name="token" value="{{ $token }}">

                                    <div class="form-group mb-2">
                                        <label class="form-label">Email</label>
                                        <input type="email"
                                               name="email"
                                               value="{{ $email ?? old('email') }}"
                                               class="form-control @error('email') is-invalid @enderror"
                                               required autofocus>

                                        @error('email')
                                            <span class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-2">
                                        <label class="form-label">New Password</label>
                                        <input type="password"
                                               name="password"
                                               class="form-control @error('password') is-invalid @enderror"
                                               required>

                                        @error('password')
                                            <span class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-3">
                                        <label class="form-label">Confirm Password</label>
                                        <input type="password"
                                               name="password_confirmation"
                                               class="form-control"
                                               required>
                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">
                                            Reset Password
                                        </button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
