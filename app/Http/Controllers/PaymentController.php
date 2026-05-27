<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Notifications\NewEventNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use YooKassa\Client;
use Inertia\Inertia;

class PaymentController extends Controller
{
    /**
     * Страница успешной оплаты
     */
    public function success(Request $request)
    {
        $orderId = $request->get('order_id');
        $order = Order::with(['project', 'bid.freelancer'])->findOrFail($orderId);

        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return Inertia::render('Payment/Success', [
            'order' => $order,
            'project' => $order->project,
            'freelancer' => $order->bid->freelancer
        ]);
    }

    /**
     * Webhook от ЮKassa
     */
    public function webhook(Request $request)
    {
        $source = file_get_contents('php://input');
        $data = json_decode($source, true);

        Log::info('ЮKassa webhook', ['data' => $data]);

        if (!$data) {
            return response('Invalid data', 400);
        }

        $paymentId = $data['object']['id'] ?? null;

        if (!$paymentId) {
            return response('Payment ID not found', 400);
        }

        $order = Order::where('payment_id', $paymentId)->first();

        if (!$order) {
            return response('Order not found', 404);
        }

        $client = new Client();
        $client->setAuth(
            config('services.yookassa.shop_id'),
            config('services.yookassa.secret_key')
        );

        $payment = $client->getPaymentInfo($paymentId);

        if ($payment->getStatus() === 'succeeded') {
            $order->update([
                'status' => 'prepaid',
                'payment_status' => 'paid',
                'prepaid_at' => now(),
                'payment_details' => array_merge($order->payment_details ?? [], [
                    'paid_at' => now(),
                    'payment_id' => $paymentId
                ])
            ]);

            // Уведомляем фрилансера о предоплате
            $freelancer = User::find($order->bid->freelancer_id);
            $freelancer->notify(new NewEventNotification('prepayment_received', [
                'order' => $order,
                'project' => $order->project,
                'amount' => $order->prepayment_amount
            ]));

            // Уведомляем заказчика
            $order->user->notify(new NewEventNotification('payment_success', [
                'order' => $order,
                'project' => $order->project
            ]));
        }

        return response('OK', 200);
    }
}
