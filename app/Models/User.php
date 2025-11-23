<?php

// app/Models/User.php

namespace App\Models;

// Tambahkan impor HasFactory
use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Concerns\HasUuids; // Digunakan untuk ULID
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    // Tambahkan HasFactory. Trait HasUuids akan otomatis mengurus pembuatan ULID.
    use HasApiTokens, HasUuids, HasFactory; 

    // Konfigurasi Kunci Primer untuk ULID
    protected $keyType = 'string';
    public $incrementing = false; // Karena ID tidak auto-increment
    
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

   /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'password' => 'hashed', 
    ];
    
    // HAPUS protected static function booted()
    // Trait HasUuids secara otomatis membuat ULID ketika model di-save, 
    // sehingga fungsi ini tidak diperlukan dan menyebabkan konflik.
}