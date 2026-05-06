@extends('layouts.app')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h2>Add New Room</h2>
    <form action="{{ route('rooms.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label">Room Number</label>
            <input type="text" name="room_number" class="form-control" value="{{ old('room_number') }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">Room Type</label>
            <select name="type" class="form-control" required>
                <option value="">Select Type...</option>
                <option value="Single" {{ old('type') == 'Single' ? 'selected' : '' }}>Single</option>
                <option value="Double" {{ old('type') == 'Double' ? 'selected' : '' }}>Double</option>
                <option value="Suite" {{ old('type') == 'Suite' ? 'selected' : '' }}>Suite</option>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="">Select Status...</option>
                <option value="Available" {{ old('status') == 'Available' ? 'selected' : '' }}>Available</option>
                <option value="Occupied" {{ old('status') == 'Occupied' ? 'selected' : '' }}>Occupied</option>
                <option value="Maintenance" {{ old('status') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Price per Night ($)</label>
            <input type="number" step="0.01" name="price_per_night" class="form-control" value="{{ old('price_per_night') }}" required>
        </div>

        <div class="d-flex justify-between" style="margin-top: 2rem;">
            <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Save Room</button>
        </div>
    </form>
</div>
@endsection
