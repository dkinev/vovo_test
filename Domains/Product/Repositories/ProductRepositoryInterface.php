<?php

declare(strict_types=1);

namespace Domains\Product\Repositories;

use Domains\Product\DTO\ProductFilterDTO;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface
{
    public function search(ProductFilterDTO $filter): LengthAwarePaginator;
}
