@extends('layouts.app')

@section('title', 'Login - EDUC SmartPharm')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="card p-4 mt-5">
            <h3 class="text-center mb-4">Login</h3>
            <form method="POST" action="{{ route('login.submit') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="email" name="email" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Remember Me</label>
                </div>

                <button type="submit" class="btn btn-primary w-100">Login</button>

                <div class="text-center mt-3">
                    <a href="{{ route('password.request') }}" class="btn btn-link">Forgot Password?</a>
                </div>

                <div class="text-center mt-2">
                    <span>Don't have an account? <a href="{{ route('register') }}">Register</a></span>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
