<?php

namespace App\Http\Controllers;

use App\Models\Travel;
use Illuminate\Http\Request;
// 1. TAMBAHKAN IMPORT INI
use App\Http\Requests\StoreTravelRequest; 

class TravelController extends Controller
{
    // READ (List): Menampilkan semua paket travel
    public function index()
    {
        $travels = Travel::orderBy('departure_date', 'asc')->get();
        
        return response()->json([
            'message' => 'Travel packages retrieved successfully',
            'data' => $travels
        ], 200);
    }

    // --- CRUD Admin (Membutuhkan autentikasi/otorisasi) ---

    // CREATE: Menyimpan paket travel baru
    // 2. UBAH PARAMETER DARI Request MENJADI StoreTravelRequest
    public function store(StoreTravelRequest $request) 
    {
        // Validasi sudah dilakukan oleh StoreTravelRequest secara otomatis.
        // Data yang sudah divalidasi diambil menggunakan $request->validated().
        $travel = Travel::create($request->validated());

        return response()->json([
            'message' => 'Travel package created successfully',
            'data' => $travel
        ], 201);
    }

    // READ (Single): Menampilkan detail satu paket travel
    public function show(Travel $travel)
    {
        // Parameter otomatis di-binding ke model Travel
        return response()->json([
            'message' => 'Travel package details retrieved successfully',
            'data' => $travel
        ], 200);
    }

    // UPDATE: Memperbarui paket travel yang ada
    // 3. UBAH PARAMETER DARI Request MENJADI StoreTravelRequest
    public function update(StoreTravelRequest $request, Travel $travel) 
    {
        // Validasi sudah dilakukan oleh StoreTravelRequest secara otomatis,
        // termasuk aturan 'sometimes' untuk update.
        $travel->update($request->validated());

        return response()->json([
            'message' => 'Travel package updated successfully',
            'data' => $travel
        ], 200);
    }

    // DELETE: Menghapus paket travel
    public function destroy(Travel $travel)
    {
        $travel->delete();

        return response()->json([
            'message' => 'Travel package deleted successfully'
        ], 200);
    }
}