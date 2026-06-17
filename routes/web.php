<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Hello from your scaled system!',
        'handled_by' => env('INSTANCE_NAME', 'Unknown Server')
    ]);
});
