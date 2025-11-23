<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
// Catatan: Jika ID InvoiceDetail Anda adalah UUID/ULID, tambahkan HasUuids di sini juga

class InvoiceDetail extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     * @var string
     */
    protected $table = 'invoice_details';
    
    /**
     * The attributes that are mass assignable.
     * Disesuaikan agar sinkron dengan OrderController.
     * @var array<int, string>
     */
    protected $fillable = [
        'invoice_id', // Foreign key ke Invoice
        'travel_id',  // Foreign key ke Travel
        'quantity',   // Kuantitas tiket yang dibeli (menggantikan ticket_quantity agar sinkron dengan Controller)
        'price_at_checkout', // Harga yang direkam saat penjualan
    ];

    /**
     * Relationship back to the main Invoice header.
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * Relationship to the Travel package.
     */
    public function travel(): BelongsTo
    {
        return $this->belongsTo(Travel::class);
    }
}