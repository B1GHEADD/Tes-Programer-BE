<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTravelRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna diizinkan untuk membuat permintaan ini.
     */
    public function authorize(): bool
    {
        return true; 
    }

    /**
     * Mendapatkan aturan validasi yang berlaku untuk request.
     */
    public function rules(): array
    {
        // 1. DEFINISI ATURAN: Semua aturan didefinisikan sebagai ARRAY 
        //    untuk menghindari masalah sintaksis saat digabungkan dengan 'sometimes'.
        $rules = [
            // Contoh: ['required', 'string', 'max:255']
            'destination' => ['required', 'string', 'max:255'],
            
            // Pastikan format tanggal sudah benar dan tidak di masa lalu
            'departure_date' => ['required', 'date', 'after_or_equal:today'], 
            
            // Waktu dalam format jam:menit:detik
            'departure_time' => ['required', 'date_format:H:i:s'],
            
            // Menggunakan 'numeric' di sini juga disarankan jika frontend sering mengirim string
            'passenger_quota' => ['required', 'integer', 'min:1'],
            'ticket_price' => ['required', 'numeric', 'min:1000'], 
        ];

        // 2. Logika untuk Metode UPDATE (PATCH/PUT)
        // Jika request-nya adalah PATCH atau PUT, kita tambahkan 'sometimes' ke setiap aturan.
        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $updatedRules = [];
            foreach ($rules as $key => $ruleArray) {
                // array_merge bekerja dengan aman karena $ruleArray sudah berupa array.
                // Aturan yang dihasilkan: ['sometimes', 'required', 'string', 'max:255']
                $updatedRules[$key] = array_merge(['sometimes'], $ruleArray);
            }
            return $updatedRules;
        }

        // Jika metode POST (CREATE), kembalikan aturan array asli
        return $rules;
    }
}