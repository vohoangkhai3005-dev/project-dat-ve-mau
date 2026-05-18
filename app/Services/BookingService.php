<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class BookingService
{
    /**
     * Tạo đặt vé mới trong giao dịch nguyên tử.
     */
    public function createBooking(User $user, array $data): Booking
    {
        return DB::transaction(function () use ($user, $data) {
            $total = 0;
            $itemsData = [];

            // Khóa hàng vé để tránh race condition
            foreach ($data['tickets'] as $row) {
                $ticket = Ticket::lockForUpdate()->findOrFail($row['ticket_id']);

                if (!$ticket->isAvailable($row['quantity'])) {
                    throw new \RuntimeException("Loại vé '{$ticket->name}' không đủ số lượng.");
                }

                $subtotal = $ticket->price * $row['quantity'];
                $total += $subtotal;

                $itemsData[] = [
                    'ticket' => $ticket,
                    'quantity' => $row['quantity'],
                    'unit_price' => $ticket->price,
                    'subtotal' => $subtotal,
                ];
            }

            $booking = Booking::create([
                'user_id' => $user->id,
                'event_id' => $data['event_id'],
                'total_amount' => $total,
                'discount' => 0,
                'payment_method' => $data['payment_method'],
                'status' => 'pending',
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'],
                'note' => $data['note'] ?? null,
            ]);

            foreach ($itemsData as $item) {
                BookingItem::create([
                    'booking_id' => $booking->id,
                    'ticket_id' => $item['ticket']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                ]);

                $item['ticket']->increment('sold', $item['quantity']);
                $booking->event->decrement('available_seats', $item['quantity']);
            }

            return $booking;
        });
    }
}
