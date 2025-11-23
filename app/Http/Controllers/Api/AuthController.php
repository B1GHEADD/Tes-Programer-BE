<?php

// app/Http/Controllers/Api/AuthController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str; // Untuk membuat ULID jika diperlukan

class AuthController extends Controller
{
    /**
     * Register a new user.
     */
    public function register(Request $request)
    {
        // 1. Validasi Input
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:50',
            'email' => 'required|string|email|max:50|unique:users',
            'password' => 'required|string|min:6|max:255', // UBAH max:50 MENJADI max:255
        ]);
        
        if ($validator->fails()) {
            return response()->json(['message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
        }

        // 2. Buat User Baru
        try {
            $user = User::create([
                // Laravel 10+ otomatis melakukan Hash pada password berkat $casts di Model
                // ID akan diisi otomatis melalui 'booted' method di Model
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password,
                'role' => 'user', // Default role 'user'
            ]);
            
            // 3. Buat Token Akses
            $token = $user->createToken('authToken')->plainTextToken;

            return response()->json([
                'message' => 'Registrasi berhasil',
                'user' => $user,
                'access_token' => $token,
                'token_type' => 'Bearer',
            ], 201);
            
        } catch (\Exception $e) {
             // Tangani error (misalnya jika ada masalah dengan DB atau ULID manual)
             return response()->json(['message' => 'Registrasi gagal.', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * User login and token generation.
     */
    public function login(Request $request)
    {
        // 1. Validasi Input
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Validasi gagal', 'errors' => $validator->errors()], 422);
        }

        // 2. Cek Kredensial
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Kredensial login tidak valid'
            ], 401);
        }

        // --- MODIFIKASI DIMULAI DI SINI (Penambahan Try-Catch) ---
        try {
            // 3. Ambil User dan Buat Token
            $user = Auth::user();
            
            // Hapus token lama jika ada (opsional, untuk keamanan)
            // $user->tokens()->delete();
            
            // Baris ini yang sering menyebabkan Fatal Error jika trait HasApiTokens bermasalah
            $token = $user->createToken('authToken')->plainTextToken; 

            return response()->json([
                'message' => 'Login berhasil',
                'user' => $user,
                'access_token' => $token,
                'token_type' => 'Bearer',
            ]);
            
        } catch (\Exception $e) {
             // Jika terjadi Fatal Error (misalnya BadMethodCallException karena trait tidak ditemukan), 
             // Kita tangkap errornya dan kembalikan pesan spesifik
             return response()->json([
                 'message' => 'Gagal membuat token akses. Periksa konfigurasi model/Sanctum.',
                 'error_detail' => $e->getMessage()
             ], 500);
        }
        // --- MODIFIKASI BERAKHIR DI SINI ---
    }
}