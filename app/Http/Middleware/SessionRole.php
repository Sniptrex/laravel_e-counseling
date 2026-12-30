<?php
namespace App\Http\Middleware; use Closure; use Illuminate\Http\Request;
class SessionRole { public function handle(Request $request, Closure $next, string ...$roles){ if(!session('auth_role')) return redirect()->route('login'); if(!in_array(session('auth_role'),$roles,true)) abort(403,'Akses ditolak.'); return $next($request);} }
