@extends('layouts.auth')

@section('title', 'Sign-in unavailable')

@section('content')
    <div class="card">
        <h2>Unable to sign in</h2>
        <p class="alert alert-danger mt-2">{{ $message }}</p>
        <p class="text-center mt-2">
            <a href="{{ route('login') }}" class="btn">Try again with Keycloak</a>
        </p>
    </div>
@endsection
