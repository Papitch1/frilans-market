<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Страница успешной оплаты
     */
    public function success()
    {
        return inertia('Payment/Success', [
            'message' => 'Оплата прошла успешно!'
        ]);
    }

    /**
     * Страница отмены оплаты
     */
    public function cancel()
    {
        return inertia('Payment/Cancel', [
            'message' => 'Оплата была отменена.'
        ]);
    }

    /**
     * Webhook для платежной системы
     */
    public function webhook(Request $request)
    {
        // Обработка webhook от платежной системы
        // Здесь будет логика подтверждения платежей

        return response()->json(['status' => 'success']);
    }
}
