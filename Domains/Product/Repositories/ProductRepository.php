<?php

declare(strict_types=1);

namespace Domains\Product\Repositories;

use Domains\Product\DTO\ProductFilterDTO;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductRepository implements ProductRepositoryInterface
{
    public function search(ProductFilterDTO $filter): LengthAwarePaginator
    {
        $query = Product::query()
            ->with(['category:id,name']); // N+1 фикс

        if ($filter->q) {
            $query->where('name', 'like', "%{$filter->q}%");
        }

        if (!empty($filter->priceFrom)) {
            $query->where('price', '>=', $filter->priceFrom);
        }

        if (!empty($filter->priceTo)) {
            $query->where('price', '<=', $filter->priceTo);
        }

        if (!empty($filter->categoryId)) {
            $query->where('category_id', $filter->categoryId);
        }

        if (!empty($filter->inStock)) {
            $query->where('in_stock', $filter->inStock);
        }

        if (!empty($filter->ratingFrom)) {
            $query->where('rating', '>=', $filter->ratingFrom);
        }

        match ($filter->sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'rating_desc' => $query->orderBy('rating', 'desc'),
            'newest' => $query->orderBy('created_at', 'desc'),
            default => $query->orderBy('id', 'desc'),
        };

        return $query->paginate(
            perPage: $filter->perPage,
            columns: ['*'],
            pageName: 'page',
            page: $filter->page,
        );
    }
}
