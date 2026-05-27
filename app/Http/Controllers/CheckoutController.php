<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Bid;
use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use YooKassa\Client;

class CheckoutController extends Controller
{
    /**
     * Страница оформления заказа
     */
    public function index(Project $project, Bid $bid)
    {
        $user = Auth::user();

        // Проверяем только авторизацию (без проверки на владельца)
        if (!$user) {
            return redirect()->route('login')->with('error', 'Необходимо авторизоваться');
        }

        // Проверяем, что заявка принадлежит проекту
        if ((int)$bid->project_id !== (int)$project->id) {
            return redirect()->back()->with('error', 'Заявка не относится к этому проекту');
        }

        // Проверяем, что заявка принята
        if ($bid->status !== 'accepted') {
            return redirect()->back()->with('error', 'Эта заявка не была принята. Статус: ' . $bid->status);
        }

        // Проверяем, не создан ли уже заказ
        $existingOrder = Order::where('bid_id', $bid->id)->first();
        if ($existingOrder) {
            return redirect()->route('payment.success', ['order_id' => $existingOrder->id])
                ->with('info', 'Заказ по этой заявке уже создан');
        }

        // Расчет предоплаты (30% по умолчанию)
        $prepaymentPercent = 30;
        $prepaymentAmount = $bid->amount * ($prepaymentPercent / 100);
        $remainingAmount = $bid->amount - $prepaymentAmount;

        return Inertia::render('Checkout/Index', [
            'project' => $project,
            'bid' => $bid,
            'freelancer' => $bid->freelancer,
            'prepayment' => [
                'percent' => $prepaymentPercent,
                'amount' => $prepaymentAmount,
                'remaining' => $remainingAmount
            ],
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'id' => $user->id
            ]
        ]);
    }

    /**
     * Обработка заказа и создание платежа
     */
    public function process(Request $request, Bid $bid)
    {
        $user = Auth::user();
        $project = $bid->project;

        // Проверяем авторизацию
        if (!$user) {
            return response()->json(['error' => 'Необходимо авторизоваться'], 401);
        }

        // Проверяем, что заявка относится к проекту
        if ((int)$bid->project_id !== (int)$project->id) {
            return response()->json(['error' => 'Заявка не относится к проекту'], 422);
        }

        // Проверяем, что заявка принята
        if ($bid->status !== 'accepted') {
            return response()->json(['error' => 'Заявка не принята. Статус: ' . $bid->status], 422);
        }

        // Валидация
        $validated = $request->validate([
            'prepayment_percent' => 'required|integer|min:10|max:100',
            'payment_method' => 'required|string',
            'agreement' => 'accepted'
        ]);

        $prepaymentAmount = $bid->amount * ($validated['prepayment_percent'] / 100);
        $remainingAmount = $bid->amount - $prepaymentAmount;

        // Проверяем, нет ли уже заказа
        $existingOrder = Order::where('bid_id', $bid->id)->first();
        if ($existingOrder) {
            return response()->json([
                'error' => 'Заказ по этой заявке уже создан',
                'existing_order_id' => $existingOrder->id
            ], 422);
        }

        // Создаем заказ
        $order = Order::create([
            'order_number' => 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid()),
            'user_id' => $user->id,
            'project_id' => $project->id,
            'bid_id' => $bid->id,
            'amount' => $bid->amount,
            'prepayment_percent' => $validated['prepayment_percent'],
            'prepayment_amount' => $prepaymentAmount,
            'remaining_amount' => $remainingAmount,
            'status' => 'pending',
            'payment_status' => 'pending'
        ]);

        // Если выбран тестовый способ оплаты
        if ($validated['payment_method'] === 'test') {
            return response()->json([
                'success' => true,
                'confirmation_url' => route('payment.success', ['order_id' => $order->id]),
                'order_id' => $order->id,
                'test_mode' => true
            ]);
        }

        // Реальная оплата через ЮKassa
        try {
            $payment = $this->createYooKassaPayment($order, $prepaymentAmount);

            $order->update([
                'payment_id' => $payment->getId(),
                'payment_details' => [
                    'confirmation_url' => $payment->getConfirmation()->getConfirmationUrl(),
                    'created_at' => now()
                ]
            ]);

            return response()->json([
                'success' => true,
                'confirmation_url' => $payment->getConfirmation()->getConfirmationUrl(),
                'order_id' => $order->id
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Создание платежа в ЮKassa
     */
    private function createYooKassaPayment($order, $amount)
    {
        $client = new Client();
        $client->setAuth(
            config('services.yookassa.shop_id'),
            config('services.yookassa.secret_key')
        );

        $idempotenceKey = uniqid('', true);

        $payment = $client->createPayment([
            'amount' => [
                'value' => (float)$amount,
                'currency' => 'RUB'
            ],
            'confirmation' => [
                'type' => 'redirect',
                'return_url' => route('payment.success', ['order_id' => $order->id])
            ],
            'capture' => true,
            'description' => "Предоплата по проекту {$order->order_number}",
            'metadata' => [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'project_id' => $order->project_id,
                'bid_id' => $order->bid_id
            ]
        ], $idempotenceKey);

        return $payment;
    }
}
