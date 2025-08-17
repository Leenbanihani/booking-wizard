<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Session;
use App\Models\Member;
use App\Services\BookingService;

class BookingWizard extends Component
{
    public $sessions = [];
    public $selectedSession = '';
    public $memberName = '';
    public $memberEmail = '';
    public $memberPhone = '';
    public $myBookings = [];

    protected $rules = [
        'selectedSession' => 'required|exists:sessions,id',
        'memberName'      => 'required|string|min:2',
        'memberEmail'     => 'required|email',
        'memberPhone'     => 'nullable|string',
    ];

    public function mount()
    {
        $this->loadSessions();
        $this->loadBookings();
    }

    public function loadSessions()
    {
        $this->sessions = Session::with('classType')
            ->withCount(['bookings as confirmed_bookings_count' => function ($q) {
                $q->where('status', 'confirmed');
            }])
            ->where('starts_at', '>', now())
            ->orderBy('starts_at')
            ->get();
    }

    public function loadBookings()
    {
        if ($this->memberEmail) {
            $member = Member::where('email', $this->memberEmail)->first();
            $this->myBookings = $member ? $member->bookings()->with('session.classType')->get() : [];
        } else {
            $this->myBookings = [];
        }
    }

    public function updatedMemberEmail()
    {
        $this->loadBookings();
    }

    public function book(BookingService $service)
    {
        $this->validate();

        $member = Member::firstOrCreate(
            ['email' => $this->memberEmail],
            ['name' => $this->memberName, 'phone' => $this->memberPhone]
        );

        $session = Session::findOrFail($this->selectedSession);

        // Prevent double booking
        if ($session->bookings()->where('member_id', $member->id)->exists()) {
            session()->flash('message', "You already booked this session!");
            return;
        }

        $booking = $service->createBooking($session, $member);

        session()->flash('message', "Booking {$booking->status}!");

        $this->reset(['selectedSession', 'memberName', 'memberEmail', 'memberPhone']);
        $this->loadBookings();
    }

   public function render()
{
    return view('livewire.booking-wizard', [
        'sessions' => $this->sessions,
        'myBookings' => $this->myBookings
    ]);
}
    
}
