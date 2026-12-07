@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
    <h2 style="margin-bottom:20px;">Update Profile</h2>

    <div class="card">
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group text-center">
                @if($user->avatar)
                    <img src="{{ asset($user->avatar) }}" alt="Profile Photo" class="avatar-lg">
                @else
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&size=90" alt="Avatar"
                        class="avatar-lg">
                @endif
            </div>

            <div class="form-group">
                <label for="photo">Profile Photo</label>
                <input type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/webp">
                @error('photo') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text" value="{{ $user->username }}" disabled>
            </div>

            <div class="form-group">
                <label>Name</label>
                <input type="text" value="{{ $user->name }}" disabled>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" value="{{ $user->email }}" disabled>
                <small style="color:#94a3b8;font-size:12px;">Your name and email are managed by Keycloak.</small>
            </div>

            <button type="submit" class="btn">Save Changes</button>
        </form>
    </div>
@endsection
