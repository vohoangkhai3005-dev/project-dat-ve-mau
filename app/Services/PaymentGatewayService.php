<?php

namespace App\Services;

use App\Models\Booking;

/**
 * Dịch vụ tích hợp cổng thanh toán: VNPay, MoMo.
 */
class PaymentGatewayService
{
    public function vnpayCreatePaymentUrl(Booking $booking): string
    {
        $tmnCode = env('VNPAY_TMN_CODE');
        $hashSecret = env('VNPAY_HASH_SECRET');
        $vnpUrl = env('VNPAY_URL');
        $returnUrl = route('payment.vnpay.return');

        $inputData = [
            'vnp_Version' => '2.1.0',
            'vnp_TmnCode' => $tmnCode,
            'vnp_Amount' => (int) ($booking->total_amount * 100),
            'vnp_Command' => 'pay',
            'vnp_CreateDate' => now()->format('YmdHis'),
            'vnp_CurrCode' => 'VND',
            'vnp_IpAddr' => request()->ip(),
            'vnp_Locale' => 'vn',
            'vnp_OrderInfo' => "Thanh toan don dat ve {$booking->code}",
            'vnp_OrderType' => 'billpayment',
            'vnp_ReturnUrl' => $returnUrl,
            'vnp_TxnRef' => $booking->code,
        ];

        ksort($inputData);
        $hashData = http_build_query($inputData, '', '&', PHP_QUERY_RFC3986);
        $secureHash = hash_hmac('sha512', $hashData, $hashSecret);

        return $vnpUrl . '?' . $hashData . '&vnp_SecureHash=' . $secureHash;
    }

    public function vnpayHandleReturn(array $params): array
    {
        $secureHash = $params['vnp_SecureHash'] ?? '';
        unset($params['vnp_SecureHash'], $params['vnp_SecureHashType']);

        ksort($params);
        $hashData = http_build_query($params, '', '&', PHP_QUERY_RFC3986);
        $expected = hash_hmac('sha512', $hashData, env('VNPAY_HASH_SECRET'));

        return [
            'success' => hash_equals($expected, $secureHash) && ($params['vnp_ResponseCode'] ?? '') === '00',
            'order_code' => $params['vnp_TxnRef'] ?? null,
            'amount' => ($params['vnp_Amount'] ?? 0) / 100,
        ];
    }

    public function momoCreatePaymentUrl(Booking $booking): string
    {
        // Placeholder: tích hợp đầy đủ MoMo API trong thực tế
        return route('bookings.confirmation', $booking->code);
    }
}
