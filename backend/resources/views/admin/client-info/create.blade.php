@extends('layouts.app')

@section('title', 'Client Details')

@section('content')
<div class="container py-4">
    <form action="{{ route('client-info.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            <section class="col-lg-7">
                <h2 class="mb-4">Client Details</h2>

                @if(session('success'))
                    <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <p class="mb-2">Please correct the errors below.</p>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="lead_name">Lead Name *</label>
                        <input id="lead_name" type="text" name="lead_name" class="form-control"
                            value="{{ old('lead_name') }}" required>
                        @error('lead_name') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="spouse_name">Spouse Name *</label>
                        <input id="spouse_name" type="text" name="spouse_name" class="form-control"
                            value="{{ old('spouse_name') }}" required>
                        @error('spouse_name') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="event_type">Event Type</label>
                        <input id="event_type" type="text" class="form-control" value="{{ $service->title }}" readonly>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="capture_date">Capture Date * (dd-mm-yyyy)</label>
                        <input id="capture_date" type="text" name="capture_date" class="form-control"
                            placeholder="dd-mm-yyyy" value="{{ old('capture_date') }}" required>
                        @error('capture_date') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="package">Package *</label>
                        <select id="package" name="package" class="form-control" required>
                            <option value="Basic" @selected(old('package', 'Basic') === 'Basic')>Basic</option>
                        </select>
                        @error('package') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Photos *</label>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label" for="photo">Upload Image/File</label>
                            <input id="photo" type="file" name="photo" class="form-control" accept="image/*">
                            @error('photo') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="photo_link">Paste the link here</label>
                            <input id="photo_link" type="url" name="photo_link" class="form-control"
                                placeholder="https://example.com/photo.jpg" value="{{ old('photo_link') }}">
                            @error('photo_link') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="editor_note">Specific Instruction for Editor "Note"</label>
                    <textarea id="editor_note" name="editor_note" class="form-control" rows="4">{{ old('editor_note') }}</textarea>
                    @error('editor_note') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Continue</button>
            </section>

            <aside class="col-lg-5">
                <h2 class="mb-4">Requirements</h2>
                <div class="card border-success mb-3">
                    <div class="card-body">
                        <h3 class="h6 text-danger">Services are included...</h3>
                        @forelse($service->features ?? [] as $requirement)
                            <p class="mb-2">➜ {{ $requirement }}</p>
                        @empty
                            <p class="text-muted mb-0">No included services have been specified.</p>
                        @endforelse
                    </div>
                </div>
                <div class="card border-success">
                    <div class="card-body">
                        <h3 class="h6">Complementary Services</h3>
                        @forelse($service->complementary_services ?? [] as $requirement)
                            <p class="mb-2">➜ {{ $requirement }}</p>
                        @empty
                            <p class="text-muted mb-0">No complementary services have been specified.</p>
                        @endforelse
                    </div>
                </div>
            </aside>
        </div>
    </form>
</div>
@endsection
