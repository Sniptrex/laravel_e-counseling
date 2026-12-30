<?php
namespace App\Http\Middleware; use Closure; use Illuminate\Http\Request;
class SessionAuth { public function handle(Request $request, Closure $next){ if(!session('auth_role') || !session('auth_id')) return redirect()->route('login')->with('error','Silakan login terlebih dahulu.'); return $next($request);} }
