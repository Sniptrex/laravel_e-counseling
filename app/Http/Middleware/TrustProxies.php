<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;

class TrustProxies extends Middleware
{
    /**
     * Header X-Forwarded-* hanya dipercaya di environment local (mis. port forwarding
     * Codespaces) atau bila TRUST_PROXIES=true (container di belakang proxy Vercel,
     * lihat Dockerfile.vercel). Di tempat lain header ini bisa dipalsukan pengunjung.
     */
    protected function proxies()
    {
        return app()->environment('local') || env('TRUST_PROXIES') ? '*' : null;
    }
}
