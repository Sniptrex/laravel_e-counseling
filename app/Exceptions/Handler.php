<?php

namespace App\Exceptions;

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\HttpException;

class Handler extends ExceptionHandler
{
    protected $dontReport = [];

    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        // Sesi habis saat halaman lama masih terbuka: tampilkan pesan, bukan layar "419".
        $this->renderable(function (HttpException $exception, $request) {
            if ($exception->getStatusCode() === 419) {
                return redirect()->to($request->routeIs('logout') ? route('login') : url()->previous(route('login')))
                    ->withInput($request->except([...$this->dontFlash, '_token']))
                    ->with('error', 'Sesi Anda sudah habis. Silakan coba kembali.');
            }
        });

        $this->renderable(function (QueryException $exception, $request) {
            if (! $request->isMethod('GET')) {
                return back()
                    ->withInput($request->except($this->dontFlash))
                    ->with('error', 'Gagal menyimpan data. Periksa koneksi lalu coba kembali; data belum tersimpan.');
            }
        });
    }
}
