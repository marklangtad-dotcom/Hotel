@extends('layouts.app')

@section('content')
<div class="card">
    <div class="d-flex justify-between align-center">
        <h2>Rooms Management</h2>
        <a href="{{ route('rooms.create') }}" class="btn btn-primary">+ Add New Room</a>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Room Number</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Price/Night</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rooms as $room)
                    <tr>
                        <td><strong>{{ $room->room_number }}</strong></td>
                        <td>{{ $room->type }}</td>
                        <td>
                            <span class="badge badge-{{ strtolower($room->status) }}">{{ $room->status }}</span>
                        </td>
                        <td>${{ number_format($room->price_per_night, 2) }}</td>
                        <td>
                            <div class="actions-group">
                                <a href="{{ route('rooms.show', $room->id) }}" class="btn btn-sm btn-secondary">View</a>
                                <a href="{{ route('rooms.edit', $room->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this room?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 2rem; color: var(--text-muted);">No rooms found. Create one to get started.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
