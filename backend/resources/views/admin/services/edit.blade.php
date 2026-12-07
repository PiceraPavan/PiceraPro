@extends('layouts.app')
@section('content')
    <div class="container">
        <h2>Edit Service</h2>
        <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('admin.services.form')
            <button class="btn btn-success mt-3">Update</button>
            <a href="{{ route('admin.services.index') }}" class="btn btn-secondary mt-3">Cancel</a>
        </form>
    </div>
@endsection