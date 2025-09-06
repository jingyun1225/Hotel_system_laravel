@extends('layout')
@section('page-css')
    <link rel="stylesheet" href="{{ asset('css/addRoom.css') }}">
@endsection

@section('content')
<div class="container">
    <h2 class="form-title">Edit Room Details</h2>

    <form method="post" action="{{ route('rooms.update', $room->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
        <div class="form-group">
            <label for="roomName">Room Name:</label>
            <input type="text" name="roomName" value="{{ old('roomName', $room->roomName) }}">
        </div>

        <div class="form-group">
            <label for="roomType">Room Type:</label>
            <select name="roomType" id="roomTypeSelect">
            @foreach(array_keys($roomMap) as $type)
                <option value="{{ $type }}" {{ old('roomType', $room->roomType) == $type ? 'selected' : '' }}>
                    {{ $type }}
                </option>
            @endforeach
            </select>
            @error('roomType')
                <small class="error-msg">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="roomImg">Upload Room Image:</label>
            <input type="file" name="roomImg">
            @if ($room->roomImg)
                <div style="margin-top:10px;">
                    <p>Current Image:</p>
                    <img src="{{ asset('storage/'.$room->roomImg) }}" alt="Room Image" style="max-width:150px;">
                </div>
            @endif
            @error('roomImg')
                <small class="error-msg">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="roomDes">Description:</label>
            <textarea name="roomDes" rows="4" placeholder="Write a short description...">{{ old('roomDes') }}</textarea>
        </div>

        <div class="form-group">
            <label for="price">Price:</label>
            <input type="text" name="price" id="price" value="{{ old('price', $room->price) }}">
        </div>

        <div class="form-group">
            <label for="capacity">Capacity:</label>
            <input type="text" name="capacity" id="capacity" value="{{ old('capacity', $room->capacity) }}">
        </div>

        <div class="form-group">
            <label for="status">Status:</label>
            <select name="status">
                <option value="available" {{ old('status', $room->status) == 'available' ? 'selected' : '' }}>Available</option>
                <option value="booked" {{ old('status', $room->status) == 'booked' ? 'selected' : '' }}>Booked</option>
                <option value="maintenance" {{ old('status', $room->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
            </select>
        </div>
        <input type="hidden" name="page" value="{{ $page }}">
        <button type="submit" class="submit-btn">Save Room</button>
</form>
</div>

<script>
    const roomData = @json($roomMap);

    function updateRoomDefaults(type) {
        if (roomData[type]) {
            document.getElementById('price').value = roomData[type].price;
            document.getElementById('capacity').value = roomData[type].capacity;
        }
    }
    document.addEventListener("DOMContentLoaded", function() {
        const roomTypeSelect = document.getElementById('roomTypeSelect');
        const selectedType = roomTypeSelect.value;

        if (selectedType) {
            updateRoomDefaults(selectedType);
        }

        roomTypeSelect.addEventListener('change', function() {
            updateRoomDefaults(this.value);
        });
    });
</script>
@endsection