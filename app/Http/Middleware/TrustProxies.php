<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;

class TrustProxies extends Middleware
{
    /**
     * Percayai header X-Forwarded-* hanya di environment local (mis. port forwarding
     * Codespaces). Di environment lain header ini bisa dipalsukan oleh pengunjung.
     */
    protected function proxies()
    {
        return app()->environment('local') ? '*' : null;
    }
}
