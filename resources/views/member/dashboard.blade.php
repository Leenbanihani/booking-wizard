<x-app-layout>
    <h1 class="text-primary mb-4 text-2xl font-bold">Member Dashboard</h1>

    <!-- Sessions Section -->
    <div class="bg-white shadow rounded p-6 mb-8">
        <h2 class="text-lg font-semibold mb-4">Available Sessions</h2>
        <table class="w-full table-auto border-collapse border border-gray-200">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2 text-left">Class Name</th>
                    <th class="border px-4 py-2">Start Time</th>
                    <th class="border px-4 py-2">Capacity</th>
                    <th class="border px-4 py-2">Seats Left</th>
                    <th class="border px-4 py-2">Action</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $dummySessions = [
                        ['name' => 'Yoga Basics', 'starts_at' => '2025-08-20 10:00', 'capacity' => 20, 'confirmed' => 5],
                        ['name' => 'Pilates Advanced', 'starts_at' => '2025-08-21 14:00', 'capacity' => 15, 'confirmed' => 15],
                        ['name' => 'Zumba', 'starts_at' => '2025-08-22 09:00', 'capacity' => 25, 'confirmed' => 10],
                    ];
                @endphp
                @foreach($dummySessions as $session)
                    @php
                        $seatsLeft = max(0, $session['capacity'] - $session['confirmed']);
                        $isFull = $seatsLeft === 0;
                    @endphp
                    <tr>
                        <td class="border px-4 py-2">{{ $session['name'] }}</td>
                        <td class="border px-4 py-2">{{ \Carbon\Carbon::parse($session['starts_at'])->format('Y-m-d H:i') }}</td>
                        <td class="border px-4 py-2 text-center">{{ $session['capacity'] }}</td>
                        <td class="border px-4 py-2 text-center">{{ $seatsLeft }}</td>
                        <td class="border px-4 py-2 text-center">
                            @if($isFull)
                                <span class="text-red-500 font-semibold">Full</span>
                            @else
                                <button class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">Book</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Member Bookings Section -->
    <div class="bg-white shadow rounded p-6">
        <h2 class="text-lg font-semibold mb-4">Your Bookings</h2>
        <ul class="list-disc pl-5">
            @php
                $dummyBookings = [
                    ['name' => 'Yoga Basics', 'starts_at' => '2025-08-15 10:00'],
                    ['name' => 'Zumba', 'starts_at' => '2025-08-12 09:00'],
                ];
            @endphp
            @foreach($dummyBookings as $booking)
                <li>{{ $booking['name'] }} - {{ \Carbon\Carbon::parse($booking['starts_at'])->format('Y-m-d H:i') }}</li>
            @endforeach
            @if(count($dummyBookings) === 0)
                <li>No bookings yet.</li>
            @endif
        </ul>
    </div>
</x-app-layout>
