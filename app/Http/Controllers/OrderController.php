<?php

namespace App\Http\Controllers;

// Menggunakan Model yang sesuai dengan tabel Anda
use App\Models\Invoice; 
use App\Models\InvoiceDetail; 
use App\Models\Travel; 
use App\Models\User; // Perlu Model User untuk laporan

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; 
use Illuminate\Database\Eloquent\ModelNotFoundException;

class OrderController extends Controller
{
    /**
     * Menyimpan order baru dari checkout (POST /api/orders).
     */
    public function store(Request $request)
    {
        $request->validate([
            'cart_items' => 'required|array|min:1',
            'cart_items.*.travel_id' => 'required|exists:travels,id',
            'cart_items.*.quantity' => 'required|integer|min:1',
            'payment_method' => 'required|string',
        ]);

        $userId = Auth::id();
        $totalAmount = 0;
        
        DB::beginTransaction();
        
        try {
            // 1. Cek Kuota & Hitung Total
            foreach ($request->cart_items as $item) {
                $travel = Travel::findOrFail($item['travel_id']);
                if ($travel->passenger_quota < $item['quantity']) {
                    DB::rollBack();
                    return response()->json(['message' => 'Quota is insufficient for ' . $travel->destination], 422);
                }
                $totalAmount += $travel->ticket_price * $item['quantity'];
            }

            // 2. Membuat Header Order (Tabel: invoices)
            $invoice = Invoice::create([
                'user_id' => $userId,
                'total_amount' => $totalAmount,
                'status' => 'PENDING', 
                'payment_method' => $request->payment_method, 
            ]);

            // 3. Membuat Order Items (Tabel: invoice_details)
            foreach ($request->cart_items as $item) {
                $travel = Travel::find($item['travel_id']);
                InvoiceDetail::create([ 
                    'invoice_id' => $invoice->id, 
                    'travel_id' => $travel->id,
                    'quantity' => $item['quantity'],
                    'price_at_checkout' => $travel->ticket_price, // Menggunakan kolom harga dari Model Anda
                ]);
            }
            
            DB::commit();

            return response()->json([
                'message' => 'Invoice created successfully. Proceed to payment.',
                'invoice_id' => $invoice->id,
                'total' => $totalAmount,
            ], 201);

        } catch (ModelNotFoundException $e) {
            DB::rollBack();
            return response()->json(['message' => 'Invoice not found.'], 404);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Invoice creation failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to create invoice due to server error.'], 500);
        }
    }
    
    /**
     * Mengambil riwayat pemesanan PAID untuk user yang sedang login (GET /api/orders).
     */
    public function index(Request $request)
    {
        $userId = Auth::id();

        if (!$userId) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        try {
            $orders = Invoice::where('user_id', $userId)
                        ->where('status', 'paid') 
                        ->with('details.travel') 
                        ->latest() 
                        ->get()
                        
                        ->map(function ($invoice) {
                            $firstDetail = $invoice->details->first();
                            $travel = $firstDetail->travel ?? null;
                            $destination = $travel ? $travel->destination : 'Multi-Item Order';
                            
                            // 🔥 PERBAIKAN KRITIS UNTUK WAKTU: Ambil hanya HH:mm:ss dari string waktu/datetime yang mungkin dikirim dari DB.
                            $departureTime = $travel ? date('H:i:s', strtotime($travel->departure_time)) : null;
                            
                            return [
                                'id' => $invoice->id,
                                'total_price' => $invoice->total_amount,
                                'status' => ucfirst(strtolower($invoice->status)), 
                                'order_date' => $invoice->created_at,
                                'destination' => $destination,
                                
                                'departure_date' => $travel ? $travel->departure_date : null,
                                'departure_time' => $departureTime, // ✅ Kirim string HH:mm:ss yang aman
                                
                                'items' => $invoice->details->map(function ($detail) {
                                    return [
                                        'destination' => $detail->travel->destination, 
                                        'quantity' => $detail->quantity,
                                        'unit_price' => $detail->price_at_checkout, 
                                    ];
                                }),
                            ];
                        });

            return response()->json([
                'message' => 'User paid orders retrieved successfully.',
                'data' => $orders
            ], 200);
            
        } catch (\Exception $e) {
            \Log::error('Failed to retrieve user orders: ' . $e->getMessage());
            return response()->json(['message' => 'Internal Server Error: Failed to retrieve data. Check log for Model/Relation errors.'], 500);
        }
    }

    /**
     * Mengambil Laporan Pemesanan Seluruh User (GET /api/orders/report).
     */
    public function report(Request $request)
    {
        try {
            // 1. Ambil semua Invoice yang statusnya PAID
            $invoices = Invoice::where('status', 'paid')
                        // 2. Eager Load relasi: User, Detail Invoice, dan Travel
                        ->with(['user', 'details.travel']) 
                        ->latest()
                        ->get();

            // 3. Format data untuk ditampilkan di Admin Dashboard
            $report = $invoices->map(function ($invoice) {
                return [
                    'id' => $invoice->id,
                    'user_id' => $invoice->user_id,
                    'user_name' => $invoice->user->name ?? $invoice->user->email, 
                    'total_amount' => $invoice->total_amount,
                    'created_at' => $invoice->created_at,

                    // Sematkan detail item untuk tampilan tabel bertingkat
                    'items' => $invoice->details->map(function ($detail) {
                        $travel = $detail->travel ?? (object)['destination' => 'Unknown', 'departure_date' => null, 'departure_time' => null];
                        // Menggunakan date() untuk memformat waktu dengan aman
                        $departureTime = $travel->departure_time ? date('H:i:s', strtotime($travel->departure_time)) : null;

                        return [
                            'destination' => $travel->destination, 
                            'quantity' => $detail->quantity,
                            'unit_price' => $detail->price_at_checkout,
                            'departure_date' => $travel->departure_date,
                            'departure_time' => $departureTime,
                        ];
                    }),
                ];
            });

            return response()->json([
                'message' => 'Admin report data retrieved successfully.',
                'data' => $report
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Admin Report Failed: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to generate report due to server error. Check log for detailed error.'], 500);
        }
    }
}