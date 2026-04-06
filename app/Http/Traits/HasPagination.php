<?php

namespace App\Http\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Trait for consistent pagination across controllers.
 * Supports both paginated and unpaginated responses for backward compatibility.
 */
trait HasPagination
{
    /**
     * Default items per page.
     */
    protected int $defaultPerPage = 25;

    /**
     * Maximum items per page (to prevent abuse).
     */
    protected int $maxPerPage = 100;

    /**
     * Apply pagination to a query based on request parameters.
     *
     * Query params:
     * - per_page: Items per page (default: 25, max: 100)
     * - page: Page number (default: 1)
     * - paginate: Set to 'false' to get all results (for backward compatibility)
     *
     * @param  Builder|Model  $query  Query builder or model instance
     * @return LengthAwarePaginator|array<mixed>
     */
    protected function paginateQuery(Builder|Model $query, ?Request $request = null): LengthAwarePaginator|array
    {
        $request = $request ?? request();

        // Allow disabling pagination for backward compatibility
        if ($request->query('paginate') === 'false' || $request->query('all') === 'true') {
            return $query->get()->all();
        }

        $perPage = min(
            (int) $request->query('per_page', $this->defaultPerPage),
            $this->maxPerPage
        );

        return $query->paginate($perPage);
    }

    /**
     * Format paginated response with consistent structure.
     *
     * @param  LengthAwarePaginator|array<mixed>  $data
     * @return array<string, mixed>
     */
    protected function formatPaginatedResponse(LengthAwarePaginator|array $data, bool $success = true): array
    {
        if (is_array($data)) {
            // Unpaginated response for backward compatibility
            return [
                'success' => $success,
                'data' => $data,
            ];
        }

        return [
            'success' => $success,
            'data' => $data->items(),
            'meta' => [
                'current_page' => $data->currentPage(),
                'last_page' => $data->lastPage(),
                'per_page' => $data->perPage(),
                'total' => $data->total(),
                'from' => $data->firstItem(),
                'to' => $data->lastItem(),
            ],
            'links' => [
                'first' => $data->url(1),
                'last' => $data->url($data->lastPage()),
                'prev' => $data->previousPageUrl(),
                'next' => $data->nextPageUrl(),
            ],
        ];
    }

    /**
     * Get per-page value from request with validation.
     */
    protected function getPerPage(?Request $request = null): int
    {
        $request = $request ?? request();

        return min(
            (int) $request->query('per_page', $this->defaultPerPage),
            $this->maxPerPage
        );
    }
}
