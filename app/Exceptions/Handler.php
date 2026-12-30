<?php

namespace App\Exceptions;

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;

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
        $this->renderable(function (QueryException $exception, $request) {
            if (! $request->isMethod('GET')) {
                return back()
                    ->withInput($request->except($this->dontFlash))
                    ->with('error', 'Gagal menyimpan data. Periksa koneksi lalu coba kembali; data belum tersimpan.');
            }
        });
    }
}
