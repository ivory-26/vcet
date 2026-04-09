<?php

namespace App\Support;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PublicApiCache
{
    public const TTL_SECONDS = 300;

    public const STALE_WHILE_REVALIDATE_SECONDS = 60;

    private const VERSION_KEY = 'public-api:version';

    public static function remember(string $scope, Closure $resolver, ?Request $request = null): mixed
    {
        return Cache::remember(
            self::key($scope, $request),
            now()->addSeconds(self::TTL_SECONDS),
            $resolver
        );
    }

    public static function headers(): array
    {
        // Disable browser caching in local environment to ensure immediate updates during development
        $isLocal = config('app.env') === 'local';
        $maxAge = $isLocal ? 0 : self::TTL_SECONDS;
        $swr = $isLocal ? 0 : self::STALE_WHILE_REVALIDATE_SECONDS;

        return [
            'Cache-Control' => sprintf(
                'public, max-age=%d, stale-while-revalidate=%d',
                $maxAge,
                $swr
            ),
            'Vary' => 'Accept',
            'X-Cache-Version' => (string) self::version(),
        ];
    }

    public static function bust(): void
    {
        Cache::forever(self::VERSION_KEY, self::version() + 1);
    }

    private static function key(string $scope, ?Request $request = null): string
    {
        $vary = $request instanceof Request ? $request->fullUrl() : $scope;

        return sprintf(
            'public-api:v%d:%s:%s',
            self::version(),
            $scope,
            sha1($vary)
        );
    }

    private static function version(): int
    {
        return (int) Cache::get(self::VERSION_KEY, 1);
    }

    public static function getVersion(): int
    {
        return self::version();
    }
}
