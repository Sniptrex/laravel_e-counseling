<?php
namespace App\Http\Middleware; use Closure; use Illuminate\Http\Request;
class GuestSession { public function handle(Request $request, Closure $next){ if(session('auth_role')) return redirect()->route('dashboard'); return $next($request);} }
