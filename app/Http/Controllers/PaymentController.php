<?php

namespace App\Http\Controllers;

use App\Facades\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PaymentController extends Controller
{
    /**
     * Charge a payment using the Payment facade
     */
    public function charge(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $result = Payment::charge($validated['amount']);

        return response()->json([
            'success' => true,
            'message' => $result,
        ]);
    }

    /**
     * Simple example route without validation (quick test)
     */
    public function testCharge(): JsonResponse
    {
        $result = Payment::test();
        // $result = Payment::charge(100);

        return response()->json([
            'message' => $result, // "Charged: 100"
        ]);
    }
}
