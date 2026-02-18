@extends('admin.layouts.app')

@section('title', 'Top Destinations')

@section('admin_content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Top Destinations</h4>
        <a href="{{ route('top-destinations.create') }}" class="btn btn-primary">Add New Destination</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            @if($destinations->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Country</th>
                                <th>City</th>
                                <th>Image</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($destinations as $destination)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $destination->country }}</td>
                                    <td>{{ $destination->city }}</td>
                                    <td>
                                        @if($destination->image)
                                            <img src="{{ asset($destination->image) }}" alt="image" style="width: 60px; height: auto; border-radius: 6px;">
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>
                                        @if($destination->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('top-destinations.edit', $destination->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('top-destinations.destroy', $destination->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this destination?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-center">No destinations found. <a href="{{ route('top-destinations.create') }}">Add one now</a>.</p>
            @endif
        </div>
    </div>
</div>
@endsection
