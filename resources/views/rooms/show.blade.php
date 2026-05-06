@extends('layouts.app')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="d-flex justify-between align-center" style="margin-bottom: 2rem;">
        <h2>Room Details</h2>
        <span class="badge badge-{{ strtolower($room->status) }}">{{ $room->status }}</span>
    </div>

    <div style="margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--border-color);">
        <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Room Number</p>
        <p style="font-size: 1.25rem; font-weight: 600;">{{ $room->room_number }}</p>
    </div>

    <div style="margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--border-color);">
        <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Type</p>
        <p style="font-size: 1.25rem;">{{ $room->type }}</p>
    </div>

    <div style="margin-bottom: 2rem;">
        <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 0.25rem;">Price per Night</p>
        <p style="font-size: 1.5rem; font-weight: 700; color: var(--success);">${{ number_format($room->price_per_night, 2) }}</p>
    </div>

    <div class="d-flex actions-group">
        <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Back to List</a>
        <a href="{{ route('rooms.edit', $room->id) }}" class="btn btn-primary">Edit Room</a>
    </div>
</div>
@endsection
