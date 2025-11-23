<?php

// routes/api.php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\TravelController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\OrderController; 
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// =========================================================================
// I. ROUTE PUBLIK (TIDAK MEMERLUKAN LOGIN)
// =========================================================================

// GET /api/travels -> Menampilkan SELURUH paket travel (PUBLIK)
Route::get('/travels', [TravelController::class, 'index']);


// =========================================================================
// II. ROUTE AUTHENTICATION (PUBLIK)
// =========================================================================

Route::controller(AuthController::class)->group(function () {
    // POST /api/register
    Route::post('/register', 'register'); 
    
    // POST /api/login
    Route::post('/login', 'login'); 
});


// =========================================================================
// III. ROUTE TERLINDUNGI (MEMERLUKAN TOKEN SANCTUM)
// =========================================================================

Route::middleware('auth:sanctum')->group(function () {

    // 1. DATA USER
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // 2. RUTE PEMESANAN (USER & ADMIN)
    Route::prefix('orders')->group(function () { 
        
        // 🔥 KRITIS: MENGAKTIFKAN RUTE GET UNTUK RIWAYAT PENGGUNA 🔥
        // GET /api/orders -> Riwayat Pemesanan User yang sedang login
        Route::get('/', [OrderController::class, 'index']); 
        
        // POST /api/orders -> Endpoint Checkout 
        Route::post('/', [OrderController::class, 'store']); 

        // RUTE LAPORAN ADMIN
        // GET /api/orders/report -> Laporan Seluruh Pemesanan PAID
        Route::get('/report', [OrderController::class, 'report']);
    });
    
    // RUTE PEMBAYARAN
    Route::post('/process-payment', [PaymentController::class, 'processPayment']); 

    // 3. RUTE TRAVEL CRUD (ADMIN)
    Route::prefix('travels')->group(function () {
        
        Route::post('/', [TravelController::class, 'store']);
        Route::get('/{travel}', [TravelController::class, 'show']);
        Route::match(['put', 'patch'], '/{travel}', [TravelController::class, 'update']);
        Route::delete('/{travel}', [TravelController::class, 'destroy']);

    });
});