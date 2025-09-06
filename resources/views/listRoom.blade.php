@extends ('layout')
@section('page-css')
    <link rel="stylesheet" href="{{ asset('css/listRoom.css') }}">
@endsection

@section('content')
<div class="container">
    <br>
    @if (\Session::has('success'))
    <div class="alert alert-success">
        <p>{{ \Session::get('success') }}</p>
    </div><br>
    @endif

    <h2>Room List</h2>
    <a href="{{ route('rooms.create') }}" class="btn btn-primary mb-3">+ Add New Room</a>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Room ID</th>
                <th>Room Name</th>
                <th>Type</th>
                <th>Capacity</th>
                <th>Price</th>
                <th>Description</th>
                <th>Status</th>
                <th>Image</th>
                <th colspan="2">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rooms as $room)
            <tr>
                <td>{{ $loop->iteration + ($rooms->currentPage()-1) * $rooms->perPage() }}</td>
                <td>{{ $room->roomID }}</td>
                <td>{{ $room->roomName }}</td>
                <td>{{ $room->roomType }}</td>
                <td>{{ $room->capacity }}</td>
                <td>{{ 'RM ' . number_format($room->price, 2) }}</td>
                <td>{{ \Illuminate\Support\Str::limit($room->roomDes, 30) }}</td>
                <td>
                    <div class="d-flex align-items-center">
                        <span class="status-dot me-2 
                            {{ $room->status === 'available' ? 'bg-success' : ($room->status === 'booked' ? 'bg-danger' : 'bg-warning') }}">
                        </span>
                        <select name="status" class="form-select form-select-sm change-status" data-id="{{ $room->id }}">
                            <option value="available" {{ $room->status === 'available' ? 'selected' : '' }}>Available</option>
                            <option value="booked" {{ $room->status === 'booked' ? 'selected' : '' }}>Booked</option>
                            <option value="maintenance" {{ $room->status === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                    </div>
                </td>
                <td>
                    @if($room->roomImg)
                        <img src="{{ asset('storage/'.$room->roomImg) }}" alt="Room Image" class="room-img" width="80">
                    @else
                        No Image
                    @endif
                </td>
                <td>
                    <a href="{{ route('rooms.edit', ['room' => $room->id, 'page' => $rooms->currentPage()]) }}" class="btn btn-warning">Edit</a>
                </td>
                <td>
                    <form action="{{ route('rooms.destroy', $room->id)}}" method="post" onsubmit="return confirm('Confirm deleting this room?')">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="page" value="{{ $rooms->currentPage() }}">
                        <button class="btn btn-danger" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center text-muted">Oops... No rooms available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="d-flex justify-content-center">
        {!! $rooms->links('pagination::bootstrap-5') !!}
    </div>
</div>

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        $('.change-status').on('change', function () {
            let roomId = $(this).data('id');
            let newStatus = $(this).val();
            let row = $(this).closest('td');
            let dot = row.find('.status-dot');

            $.ajax({
                url: "/rooms/" + roomId + "/status",
                type: "PATCH",
                data: {
                    _token: "{{ csrf_token() }}",
                    status: newStatus
                },
                success: function (response) {
                    dot.removeClass('bg-success bg-danger bg-warning');
                    if (newStatus === 'available') {
                        dot.addClass('bg-success');
                    } else if (newStatus === 'booked') {
                        dot.addClass('bg-danger');
                    } else {
                        dot.addClass('bg-warning');
                    }
                    alert("✅ Room status updated to " + newStatus);
                },
                error: function () {
                    alert("❌ Failed to update room status.");
                }
            });
        });
    });
</script>
@endsection