<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class HealthCheckController extends Controller
{
    public function index()
    {
        $checks = [
            'laravel' => app()->version(),
            'database' => 'unknown',
            'cache' => 'unknown',
        ];

        // ✅ Cek Database
        try {
            DB::connection()->getPdo();
            $checks['database'] = 'ok';
        } catch (\Throwable $e) {
            Log::error('Healthcheck DB error: ' . $e->getMessage());
            $checks['database'] = 'error';
        }

        // ✅ Cek Cache
        try {
            Cache::put('healthcheck', 'ok', 5);
            $checks['cache'] = Cache::get('healthcheck') === 'ok' ? 'ok' : 'error';
        } catch (\Throwable $e) {
            Log::error('Healthcheck cache error: ' . $e->getMessage());
            $checks['cache'] = 'error';
        }

        $status = in_array('error', $checks, true) ? 500 : 200;

        return response()->json([
            'status' => $status === 200 ? 'ok' : 'error',
            'services' => $checks,
        ], $status);
    }
}
