<?php

declare(strict_types=1);

namespace Domains\Product\Services;

use Domains\Product\DTO\ProductFilterDTO;
use Domains\Product\Repositories\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class ProductsService
{
    public function __construct(
        private ProductRepositoryInterface $repository
    ) {
        //
    }

    public function search(ProductFilterDTO $filter): LengthAwarePaginator
    {
//        $cacheKey = $this->buildCacheKey($filter);
//
//        return Cache::remember($cacheKey, 300, function () use ($filter) {
            return $this->repository->search($filter);
//        });
    }

    private function buildCacheKey(ProductFilterDTO $filter): string
    {
        return 'products:' . md5(json_encode([
                'q' => $filter->q,
                'priceFrom' => $filter->priceFrom,
                'priceTo' => $filter->priceTo,
                'categoryId' => $filter->categoryId,
                'inStock' => $filter->inStock,
                'ratingFrom' => $filter->ratingFrom,
                'sort' => $filter->sort,
                'page' => $filter->page,
                'perPage' => $filter->perPage,
            ]));
    }
}
