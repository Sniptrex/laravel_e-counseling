<?php

// Dipisah dari routes/web.php agar tetap tersedia saat route di-cache.
use Illuminate\Support\Facades\DB;

function make_id($prefix, $table, $col) {
    // ID bertipe string tidak boleh dicari dengan orderBy biasa karena urutan
    // leksikografis dapat menempatkan RM999 setelah RM2011 dan memicu duplikat.
    $maxNumber = DB::table($table)
        ->pluck($col)
        ->map(fn ($value) => (int) preg_replace('/\D/', '', (string) $value))
        ->max() ?? 0;
    $n = $maxNumber + 1;
    return $prefix . str_pad($n, 3, '0', STR_PAD_LEFT);
}
function auth_role() { return session('auth_role'); }
function auth_id() { return session('auth_id'); }
