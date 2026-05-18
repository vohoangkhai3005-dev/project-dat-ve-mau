<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private PaymentGatewayService $gateway) {}

    public function vnpayCreate(Booking $booking)
    {
        $url = $this->gateway->vnpayCreatePaymentUrl($booking);
        return redirect()->away($url);
    }

    public function vnpayReturn(Request $request)
    {
        $result = $this->gateway->vnpayHandleReturn($request->all());
        $booking = Booking::where('code', $result['order_code'])->firstOrFail();

        if ($result['success']) {
            $booking->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);
            return redirect()->route('bookings.confirmation', $booking->code)
                ->with('success', 'Thanh toán thành công!');
        }

        return redirect()->route('bookings.confirmation', $booking->code)
            ->with('error', 'Thanh toán thất bại. Vui lòng thử lại.');
    }

    public function momoCreate(Booking $booking)
    {
        $url = $this->gateway->momoCreatePaymentUrl($booking);
        return redirect()->away($url);
    }
}
