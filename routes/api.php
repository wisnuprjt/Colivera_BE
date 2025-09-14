<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        'app'    => config('app.name'),
        'status' => 'ok',
        'time'   => now()->toISOString(),
        'db'     => \DB::connection()->getDriverName(), // cek koneksi DB
    ]);
});
