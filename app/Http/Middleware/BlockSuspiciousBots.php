<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockSuspiciousBots
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $userAgent = $request->userAgent();

        // Block specific user agents identified in attack logs
        // The "node" user agent was specifically seen in the flooding logs
        $blockedAgents = ['node', 'node-fetch', 'axios', 'python-requests', 'postmanruntime'];

        if ($userAgent && in_array(strtolower($userAgent), $blockedAgents)) {
            return response()->json([
                'message' => 'Access denied: Suspicious user agent detected.',
            ], 403);
        }

        return $next($request);
    }
}
