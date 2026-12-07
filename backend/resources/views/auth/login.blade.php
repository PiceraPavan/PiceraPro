@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <div class="card">
        <h2>Login</h2>

        @if($errors->has('login'))
            <div class="alert alert-danger">{{ $errors->first('login') }}</div>
        @endif

        <form action="{{ route('login') }}" method="POST" novalidate>
            @csrf

            <div class="form-group">
                <label for="login">Email or User ID *</label>
                <input type="text" name="login" id="login" value="{{ old('login') }}"
                    class="@error('login') is-invalid @enderror" placeholder="Enter email or user id">
                @error('login') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="password">Password *</label>
                <input type="password" name="password" id="password" class="@error('password') is-invalid @enderror">
                @error('password') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <div class="checkbox-row">
                    <input type="checkbox" name="remember" id="remember" value="1">
                    <label for="remember" style="margin:0;font-weight:400;">Remember me</label>
                </div>
            </div>

            <button type="submit" class="btn">Login</button>
        </form>

        <p class="text-center mt-2">
            Don't have an account? <a href="{{ route('register') }}" class="link">Register</a>
        </p>
    </div>
@endsection