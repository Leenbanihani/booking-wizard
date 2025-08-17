<div>
    <label>Select a session</label>
    <select wire:model="selectedSession">
        <option value="">-- Select a session --</option>
        @foreach($sessions as $session)
            @php
                $capacity = $session->capacity ?? ($session->classType->capacity ?? 0);
                $confirmed = $session->confirmed_bookings_count ?? 0;
                $seats_left = max(0, $capacity - $confirmed);
                $is_full = $capacity > 0 && $seats_left <= 0;
            @endphp
            <option value="{{ $session->id }}" @if($is_full) disabled @endif>
                {{ $session->classType->name }} — {{ \Carbon\Carbon::parse($session->starts_at)->format('Y-m-d H:i') }}
                ({{ $confirmed }}/{{ $capacity }} @if($is_full) — Full @else — {{ $seats_left }} left @endif)
            </option>
        @endforeach
    </select>

    <div class="mt-4">
        <h2>Your Bookings</h2>
        <ul>
            @forelse($myBookings as $booking)
                <li>{{ $booking->session->classType->name }} — {{ \Carbon\Carbon::parse($booking->session->starts_at)->format('Y-m-d H:i') }}</li>
            @empty
                <li>No bookings yet.</li>
            @endforelse
        </ul>
    </div>
</div>
