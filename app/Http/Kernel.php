<?php
namespace App\Http; use Illuminate\Foundation\Http\Kernel as HttpKernel;
class Kernel extends HttpKernel {
 protected $middleware=[\App\Http\Middleware\TrustProxies::class,\Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,\Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class];
 protected $middlewareGroups=['web'=>[\Illuminate\Cookie\Middleware\EncryptCookies::class,\Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,\Illuminate\Session\Middleware\StartSession::class,\Illuminate\View\Middleware\ShareErrorsFromSession::class,\App\Http\Middleware\VerifyCsrfToken::class,\Illuminate\Routing\Middleware\SubstituteBindings::class],'api'=>[\Illuminate\Routing\Middleware\SubstituteBindings::class]];
 protected $routeMiddleware=['session.auth'=>\App\Http\Middleware\SessionAuth::class,'role'=>\App\Http\Middleware\SessionRole::class,'guest.session'=>\App\Http\Middleware\GuestSession::class];
}
