<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids; // Untuk ID UUID/ULID

class Invoice extends Model
{
    use HasFactory, HasUuids; // Mengaktifkan UUID/ULID

    protected $table = 'invoices';
    
    // Field yang diizinkan untuk diisi massal dari OrderController
    protected $fillable = [
        'user_id',
        'total_amount',
        'payment_method',
        'status', // Status: PENDING, PAID, FAILED
    ];

    protected $casts = [
        'total_amount' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi ke detail item pesanan (One-to-Many).
     * Dibutuhkan oleh $invoice->details()->createMany(...) di OrderController.
     */
    public function details(): HasMany
    {
        return $this->hasMany(InvoiceDetail::class); 
    }

    /**
     * Relasi ke Model User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}