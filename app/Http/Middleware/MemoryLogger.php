<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware to log memory usage for each request.
 * Works both locally and in deployed environments (Render, etc.)
 */
class MemoryLogger
{
    /**
     * Memory threshold in MB to trigger warning logs.
     */
    private const WARNING_THRESHOLD_MB = 64;

    /**
     * Memory threshold in MB to trigger critical logs.
     */
    private const CRITICAL_THRESHOLD_MB = 128;

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $startMemory = memory_get_usage(true);
        $startTime = microtime(true);

        $response = $next($request);

        $endMemory = memory_get_usage(true);
        $peakMemory = memory_get_peak_usage(true);
        $endTime = microtime(true);

        $memoryUsedMb = ($endMemory - $startMemory) / 1024 / 1024;
        $peakMemoryMb = $peakMemory / 1024 / 1024;
        $executionTimeMs = ($endTime - $startTime) * 1000;

        // Add memory info to response headers for monitoring
        $response->headers->set('X-Memory-Peak-MB', round($peakMemoryMb, 2));
        $response->headers->set('X-Memory-Used-MB', round($memoryUsedMb, 2));
        $response->headers->set('X-Execution-Time-Ms', round($executionTimeMs, 2));

        // Log based on memory usage levels
        $logData = [
            'method' => $request->method(),
            'path' => $request->path(),
            'memory_used_mb' => round($memoryUsedMb, 2),
            'memory_peak_mb' => round($peakMemoryMb, 2),
            'execution_time_ms' => round($executionTimeMs, 2),
            'status' => $response->getStatusCode(),
            'environment' => app()->environment(),
        ];

        if ($peakMemoryMb >= self::CRITICAL_THRESHOLD_MB) {
            Log::channel('memory')->critical('CRITICAL MEMORY USAGE', $logData);
        } elseif ($peakMemoryMb >= self::WARNING_THRESHOLD_MB) {
            Log::channel('memory')->warning('High memory usage', $logData);
        } elseif (config('app.debug')) {
            // Only log normal requests in debug mode
            Log::channel('memory')->debug('Request completed', $logData);
        }

        return $response;
    }
}
