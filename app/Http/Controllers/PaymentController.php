<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Travel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PaymentController extends Controller
{
    /**
     * Handles the successful payment process and updates invoice status and travel quota.
     * POST /api/process-payment
     */
    public function processPayment(Request $request)
    {
        $request->validate([
            'invoice_id' => 'required|string',
            'payment_method' => 'required|string',
        ]);

        $invoiceId = $request->invoice_id;

        DB::beginTransaction();

        try {
            // 1. Find the Invoice and lock it for update
            // Assuming your Invoice model uses ULID/UUID strings for IDs
            $invoice = Invoice::where('id', $invoiceId)->lockForUpdate()->firstOrFail();

            if ($invoice->status === 'paid') {
                DB::rollBack();
                return response()->json(['message' => 'Payment already processed.'], 200);
            }

            // 2. Iterate through Invoice Details and deduct quota
            foreach ($invoice->details as $detail) {
                $travel = Travel::find($detail->travel_id);
                $quantity = $detail->quantity;

                if ($travel && $travel->passenger_quota >= $quantity) {
                    // 🔥 KRITIS: Lakukan Pengurangan Kuota
                    $travel->passenger_quota -= $quantity;
                    $travel->save();
                } else {
                    DB::rollBack();
                    // Ini seharusnya dicegah di OrderController@store, tapi perlu diatasi di sini juga.
                    return response()->json(['message' => 'Quota insufficient for payment completion.'], 422);
                }
            }

            // 3. Set Invoice Status to PAID
            $invoice->status = 'paid';
            $invoice->save();

            DB::commit();

            return response()->json([
                'message' => 'Payment successful and quota updated.',
            ], 200);

        } catch (ModelNotFoundException $e) {
            DB::rollBack();
            return response()->json(['message' => 'Invoice not found.'], 404);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error("Payment/Quota Deduction Failed: " . $e->getMessage());
            return response()->json(['message' => 'Payment processing failed due to server error.'], 500);
        }
    }
}