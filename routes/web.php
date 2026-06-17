<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $hostname = gethostname();

    // Check if the hostname matches our cluster setup strings or hashes
    if (str_contains($hostname, 'auction_app_1') || str_contains($hostname, 'app_1') || str_contains($hostname, '147df6')) {
        $serverName = 'App-Server-One';
    } elseif (str_contains($hostname, 'auction_app_2') || str_contains($hostname, 'app_2') || str_contains($hostname, '0fabe0')) {
        $serverName = 'App-Server-Two'; // <--- Maps your second container hash perfectly!
    } else {
        // Fallback placeholder
        $serverName = 'Container-' . substr($hostname, 0, 6);
    }

    return response()->json([
        'message' => 'Hello from your scaled system!',
        'handled_by' => $serverName
    ]);
});
