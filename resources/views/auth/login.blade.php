@extends('admin.layouts.guest')

@section('title', 'Login')

@section('content')
    <section class="vh-lg-100 mt-5 mt-lg-0 bg-soft d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center form-bg-image"
                data-background-lg="{{ asset('admin/assets/img/illustrations/signin.svg') }}">
                <div class="col-12 d-flex align-items-center justify-content-center">
                    <div class="bg-white shadow border-0 rounded p-4 p-lg-5 w-100 fmxw-500">

                        <h1 class="h3 mb-4 text-center">Sign in to your account</h1>

                        {{-- Errors --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <!-- Email -->
                            <div class="form-group mb-4">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                                    required autofocus>
                            </div>

                            <!-- Password -->
                            <div class="form-group mb-4">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <!-- Remember -->
                            <div class="d-flex justify-content-between mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                    <label class="form-check-label" for="remember">
                                        Remember me
                                    </label>
                                </div>

                                <a href="{{ route('password.request') }}" class="small">
                                    Forgot password?
                                </a>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-gray-800">
                                    Sign in
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <span>Not registered?</span>
                            <a href="{{ route('register') }}" class="fw-bold">
                                Create account
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
