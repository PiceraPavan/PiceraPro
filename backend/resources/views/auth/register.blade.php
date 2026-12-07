@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <div class="card">
        <h2>Create Account</h2>

        <form action="{{ route('register') }}" method="POST" novalidate>
            @csrf

            <div class="form-group">
                <label for="name">Full Name *</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}"
                    class="@error('name') is-invalid @enderror">
                @error('name') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                    class="@error('email') is-invalid @enderror">
                @error('email') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="user_id">User ID *</label>
                <input type="text" name="user_id" id="user_id" value="{{ old('user_id') }}"
                    class="@error('user_id') is-invalid @enderror">
                @error('user_id') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="password">Password *</label>
                <input type="password" name="password" id="password" class="@error('password') is-invalid @enderror">
                @error('password') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password *</label>
                <input type="password" name="password_confirmation" id="password_confirmation">
            </div>

            <div class="form-group">
                <div class="checkbox-row">
                    <input type="checkbox" name="terms" id="terms" value="1" {{ old('terms') ? 'checked' : '' }}>
                    <label for="terms" style="margin:0;font-weight:400;">I agree to the Terms &amp; Conditions</label>
                </div>
                @error('terms') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn">Create Account</button>
        </form>

        <p class="text-center mt-2">
            Already have an account? <a href="{{ route('login') }}" class="link">Login</a>
        </p>
    </div>
@endsection