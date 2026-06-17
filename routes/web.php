<?php

use Illuminate\Support\Facades\Route;
use App\Models\Item;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;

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

// Your new dynamic database testing route
Route::get('/cache-test/{id}', function ($id) {
    $hostname = gethostname();
    $serverName = str_contains($hostname, '147df6') ? 'App-Server-One' : (str_contains($hostname, '0fabe0') ? 'App-Server-Two' : 'Container-' . substr($hostname, 0, 6));

    // Try to get the item from Redis, fallback to DB if not present
    $startTime = microtime(true);

    $item = Cache::remember("auction_item:{$id}", 10, function () use ($id) {
        // This closure runs ONLY if the item is not in Redis
        return Item::find($id);
    });

    $duration = microtime(true) - $startTime;

    if (!$item) {
        return response()->json(['error' => 'Item not found'], 404);
    }

    return response()->json([
        'handled_by' => $serverName,
        'source' => $duration > 0.005 ? 'Database (Cache Miss)' : 'Redis Cache (Cache Hit!)',
        'query_time_seconds' => round($duration, 5),
        'item' => $item
    ]);
});


Route::get('/api/v1/items', function (Request $request) {
    $cursor = $request->query('cursor', 'default');
    $cacheKey = "auction_items_page:{$cursor}";

    // FAANG Rule: Cache ONLY primitive data types (Arrays, Strings, Numbers), never full PHP Objects!
    $cachedPayload = Cache::remember($cacheKey, 60, function () {
        // Fetch 15 items at a time
        $paginatedData = Item::orderBy('id', 'asc')->cursorPaginate(15);

        // Convert everything to a clean, lightweight array before pushing to Redis
        return [
            'per_page' => $paginatedData->perPage(),
            'next_cursor' => $paginatedData->nextCursor() ? $paginatedData->nextCursor()->encode() : null,
            'has_more' => $paginatedData->hasMorePages(),
            'items' => $paginatedData->items()
        ];
    });

    // Track which cluster node is processing this specific batch load
    $hostname = gethostname();
    if (str_contains($hostname, 'auction_app_1') || str_contains($hostname, 'app_1') || str_contains($hostname, '147df6')) {
        $serverName = 'App-Server-One';
    } elseif (str_contains($hostname, 'auction_app_2') || str_contains($hostname, 'app_2') || str_contains($hostname, '0fabe0')) {
        $serverName = 'App-Server-Two';
    } else {
        $serverName = 'Container-' . substr($hostname, 0, 6);
    }

    return response()->json([
        'cluster_node' => $serverName,
        'architecture_style' => 'FAANG Array-Serialized Keyset Pagination',
        'meta' => [
            'per_page' => $cachedPayload['per_page'],
            'next_cursor' => $cachedPayload['next_cursor'],
            'has_more' => $cachedPayload['has_more'],
        ],
        'data' => $cachedPayload['items'],
    ]);
});
