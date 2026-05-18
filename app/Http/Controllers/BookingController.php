<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Event;
use App\Models\Ticket;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function __construct(private BookingService $bookingService) {}

    public function checkout(Event $event)
    {
        abort_if($event->isSoldOut(), 410, 'Sự kiện đã hết vé.');
        $event->load('tickets');
        return view('bookings.checkout', compact('event'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'event_id' => 'required|exists:events,id',
            'tickets' => 'required|array|min:1',
            'tickets.*.ticket_id' => 'required|exists:tickets,id',
            'tickets.*.quantity' => 'required|integer|min:1|max:10',
            'customer_name' => 'required|string|max:120',
            'customer_email' => 'required|email|max:120',
            'customer_phone' => 'required|string|max:20',
            'payment_method' => 'required|in:vnpay,momo,cash',
            'note' => 'nullable|string|max:500',
        ]);

        try {
            $booking = $this->bookingService->createBooking(Auth::user(), $data);
            return redirect()
                ->route('bookings.confirmation', $booking->code)
                ->with('success', 'Đặt vé thành công! Mã đặt vé: ' . $booking->code);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function confirmation(Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id() && !Auth::user()?->isAdmin(), 403);
        $booking->load(['event', 'items.ticket']);
        return view('bookings.confirmation', compact('booking'));
    }

    public function myTickets()
    {
        $bookings = Auth::user()
            ->bookings()
            ->with('event')
            ->latest()
            ->paginate(10);

        return view('bookings.my-tickets', compact('bookings'));
    }

    public function cancel(Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id(), 403);

        if (!$booking->canCancel()) {
            return back()->with('error', 'Không thể hủy đặt vé này.');
        }

        DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'cancelled']);
            foreach ($booking->items as $item) {
                $item->ticket->decrement('sold', $item->quantity);
                $booking->event->increment('available_seats', $item->quantity);
            }
        });

        return back()->with('success', 'Đã hủy đặt vé thành công.');
    }
}
