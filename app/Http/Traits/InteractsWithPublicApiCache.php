<?php

namespace App\Http\Traits;

use App\Support\PublicApiCache;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

trait InteractsWithPublicApiCache
{
    protected function publicCachedJson(string $scope, Closure $resolver, ?Request $request = null): JsonResponse
    {
        $payload = PublicApiCache::remember($scope, $resolver, $request);

        return response()->json($payload, 200, PublicApiCache::headers());
    }

    protected function bustPublicApiCache(): void
    {
        PublicApiCache::bust();
    }
}
