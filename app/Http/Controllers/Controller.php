<?php

namespace App\Http\Controllers;

// WAJIB: Import BaseController dari Laravel Framework
use Illuminate\Routing\Controller as BaseController; 

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

// Semua controller Anda (Auth, Travel, Order, Payment) akan extend kelas ini
abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}