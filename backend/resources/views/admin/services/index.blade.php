@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Services</h2>
        <p>
            <a href="{{ route('admin.instructions.index') }}" class="btn btn-outline-primary">Instruction settings</a>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Orders</a>
        </p>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary mb-3">+ Add Service</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Category / service path</th>
                    <th>Parent</th>
                    <th>Link</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $s)
                    <tr>
                        <td>{{ $s->sort_order }}</td>
                        <td><img src="{{ $s->image_url }}" width="70" height="60" style="object-fit:cover;border-radius:6px;">
                        </td>
                        <td>{{ $s->admin_path }}</td>
                        <td>{{ $s->admin_parent_path }}</td>
                        <td>{{ $s->link }}</td>
                        <td>{{ $s->is_active ? 'Yes' : 'No' }}</td>
                        <td>
                            <a href="{{ route('admin.services.create', ['parent_id' => $s->id]) }}" class="btn btn-sm btn-outline-primary">Add subcategory</a>
                            <a href="{{ route('admin.services.edit', $s) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.services.destroy', $s) }}" method="POST" style="display:inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No services yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection