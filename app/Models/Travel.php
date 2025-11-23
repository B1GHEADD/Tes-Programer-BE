<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids; 

class Travel extends Model
{
    use HasFactory, HasUuids;

    // FIX KRUSIAL: Secara eksplisit tentukan nama tabel yang benar (jamak)
    protected $table = 'travels'; 

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'destination',
        'departure_date',
        'departure_time',
        'passenger_quota',
        'ticket_price',
    ];

    /**
     * The attributes that should be cast to native types.
     */
    protected $casts = [
        'departure_date' => 'date', 
        'departure_time' => 'datetime:H:i:s', 
    ];
}