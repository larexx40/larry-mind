<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;

trait PaginationResponseTrait
{
    use ApiResponse;

    /**
     * @param class-string<JsonResource> $resourceClass
     * @param string $dataKey - The key to use for the data (e.g., 'posts', 'comments', 'categories')
     */
    protected function paginateResponse(string $resourceClass, Builder $query, string $dataKey = 'data', array $extra = [], $message = 'Successful'): JsonResponse
    {
        $all = request()->boolean('all');
        $perPage = request()->get('per_page', 20);
        $page = request()->get('page', 1);

        // Validate per_page parameter
        if (!is_numeric($perPage) || $perPage < 1 || $perPage > 100) {
            $perPage = 20;
        }

        // Validate page parameter
        if (!is_numeric($page) || $page < 1) {
            $page = 1;
        }

        $items = $all ? $query->get() : $query->paginate($perPage, ['*'], 'page', $page);
        $pagination = $all
            ? [
                'current_page'  => 1,
                'total_page'    => 1,
                'total'         => $items->count(),
                'per_page'      => $items->count(),
                'next_page_url' => null,
                'prev_page_url' => null,
            ]
            : [
                'current_page'  => $items->currentPage(),
                'total_page'    => $items->lastPage(),
                'total'         => $items->total(),
                'per_page'      => $items->perPage(),
                'next_page_url' => $items->nextPageUrl(),
                'prev_page_url' => $items->previousPageUrl(),
            ];

        return $this->successResponse(array_merge([
            $dataKey       => $resourceClass::collection($items),
            'pagination' => $pagination,
        ], $extra), $message);
    }
}
