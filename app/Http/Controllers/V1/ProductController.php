<?php

namespace App\Http\Controllers\V1;

use App\Enums\CacheTag;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\ProductIndexRequest;
use App\Http\Resources\V1\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    public function index(ProductIndexRequest $request): JsonResponse
    {
        $cacheKey = 'products:' . md5(http_build_query($request->validated()));
        $ttl      = 300;

        $query = fn() => Product::query()
            ->when(
                $request->category,
                fn($q) => $q->byCategory($request->integer('category'))
            )
            ->when(
                $request->search,
                fn($q) => $q->search($request->search)
            )
            ->paginate($request->integer('per_page', 15));

        $cachedProducts = Cache::tags([CacheTag::Products->value])
            ->remember($cacheKey, $ttl, $query);

        return $this->paginatedResponse(
            ProductResource::collection($cachedProducts)
        );
    }
}
