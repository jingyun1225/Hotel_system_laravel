@extends('layout')

@section('content')
<div class="container mt-5" style="max-width: 550px;">
    <h2 class="text-center mb-3">Admin Dashboard</h2>

    <div class="row mt-4">
        <div class="col-12 mb-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">Add Room</h5>
                    <p class="card-text text-muted">Add a new room to the system.</p>
                    <a href="{{ route('rooms.create') }}" class="btn btn-success w-100">➕ Add</a>
                </div>
            </div>
        </div>

        <div class="col-12 mb-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">List Rooms</h5>
                    <p class="card-text text-muted">See all rooms and manage them easily.</p>
                    <a href="{{ route('rooms.index') }}" class="btn btn-primary w-100">📋 List</a>
                </div>
            </div>
        </div>

        <div class="col-12 mb-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">Edit Room</h5>
                    <p class="card-text text-muted">Update room information from the list page.</p>
                    <a href="{{ route('rooms.index') }}" class="btn btn-warning w-100">✏️ Edit</a>
                </div>
            </div>
        </div>

        <div class="col-12 mb-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">Delete Room</h5>
                    <p class="card-text text-muted">Remove a room permanently from the system.</p>
                    <a href="{{ route('rooms.index') }}" class="btn btn-danger w-100">🗑 Delete</a>
                </div>
            </div>
        </div>

        <div class="col-12 mb-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title">Change Status</h5>
                    <p class="card-text text-muted">Toggle availability of a room inside the list page.</p>
                    <a href="{{ route('rooms.index') }}" class="btn btn-secondary w-100">🔄 Change</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
