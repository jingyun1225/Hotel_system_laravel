@extends('layout')
@section('page-css')
    <link rel="stylesheet" href="{{ asset('css/addRoom.css') }}">
@endsection

@section('content')
<div class="container">
    <h2 class="form-title">Register a New Room</h2>

    <form action="{{ route('rooms.store') }}" method="POST" enctype="multipart/form-data" class="room-form">
        @csrf
        <div class="form-group">
            <label for="roomName">Room Name:</label>
            <input type="text" name="roomName" placeholder="Ocean View Suite" value="{{ old('roomName') }}">
            @error('roomName')
                <small class="error-msg">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="roomType">Room Type:</label>
            <select name="roomType" id="roomTypeSelect">
                <option disabled selected>-- Select Room Type --</option>
                @foreach(array_keys($roomMap) as $type)
                    <option value="{{ $type }}">{{ $type }}</option>
                @endforeach
            </select>
            @error('roomType')
                <small class="error-msg">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="roomImg">Upload Room Image:</label>
            <input type="file" name="roomImg">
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
            <input type="text" id="price" readonly>
        </div>

        <div class="form-group">
            <label for="capacity">Capacity:</label>
            <input type="text" id="capacity" readonly>
        </div>

        <div class="form-group">
            <label for="status">Status:</label>
            <select name="status">
                <option value="available">Available</option>
                <option value="booked">Booked</option>
                <option value="maintenance">Maintenance</option>
            </select>
        </div>

        <button type="submit" class="submit-btn">Add Room</button>
    </form>
</div>

<script>
    const roomMap = @json($roomMap);

    const roomTypeSelect = document.getElementById('roomTypeSelect');
    const priceInput = document.getElementById('price');
    const capacityInput = document.getElementById('capacity');

    roomTypeSelect.addEventListener('change', function() {
        const selectedType = this.value;
        if(roomMap[selectedType]){
            priceInput.value = roomMap[selectedType].price;
            capacityInput.value = roomMap[selectedType].capacity;
        } else {
            priceInput.value = '';
            capacityInput.value = '';
        }
    });
</script>

@endsection