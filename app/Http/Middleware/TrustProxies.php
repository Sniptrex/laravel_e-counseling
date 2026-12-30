<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;

class TrustProxies extends Middleware
{
    // Vercel meneruskan request lewat proxy; header ini dipakai agar URL tetap https.
    protected $proxies = '*';
}
