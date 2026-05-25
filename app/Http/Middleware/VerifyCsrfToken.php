<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * URIs yang dikecualikan dari verifikasi CSRF.
     * (Peserta test menggunakan token undangan bukan CSRF token)
     */
    protected $except = [
        // Endpoint AJAX anti-cheat tidak perlu CSRF
        // 'test/tab-switch/*',
    ];
}
