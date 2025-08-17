<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Session;
use App\Models\Member;
use Illuminate\Support\Facades\Log;

class BookingService
{
    public function createBooking(Session $session, Member $member): Booking
    {
        $confirmedCount = $session->bookings()->where('status','confirmed')->count();
        $capacity = $session->capacity ?? $session->classType->capacity;

        $status = ($confirmedCount >= $capacity) ? 'waitlisted' : 'confirmed';

        $booking = Booking::create([
            'session_id' => $session->id,
            'member_id' => $member->id,
            'status' => $status,
        ]);

        Log::info("Booking {$status} for member {$member->email} session {$session->id}");

        return $booking;
    }

    public function cancelBooking(Booking $booking)
    {
        $wasConfirmed = $booking->status === 'confirmed';
        $booking->update(['status'=>'canceled']);

        if($wasConfirmed) {
            $waitlisted = $booking->session->bookings()
                ->where('status','waitlisted')
                ->orderBy('created_at')
                ->first();

            if($waitlisted) {
                $waitlisted->update(['status'=>'confirmed']);
                Log::info("Waitlisted booking promoted to confirmed: member {$waitlisted->member->email}");
            }
        }
    }
}
