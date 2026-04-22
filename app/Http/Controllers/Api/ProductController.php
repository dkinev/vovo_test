<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use Domains\Product\Services\ProductsService;
use Domains\Product\DTO\ProductFilterDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductIndexRequest;
use App\Http\Resources\ProductResource;

class ProductController extends Controller
{
    public function __construct(
        private ProductsService $service
    ) {
        //
    }

    /**
     * @OA\Get(
     *     path="/api/products",
     *     summary="Get products",
     *     @OA\Parameter(name="q", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="price_from", in="query", @OA\Schema(type="number")),
     *     @OA\Parameter(name="price_to", in="query", @OA\Schema(type="number")),
     *     @OA\Parameter(name="category_id", in="query", @OA\Schema(type="integer")),
     *     @OA\Parameter(name="in_stock", in="query", @OA\Schema(type="boolean")),
     *     @OA\Parameter(name="rating_from", in="query", @OA\Schema(type="number")),
     *     @OA\Parameter(
     *         name="sort",
     *         in="query",
     *         @OA\Schema(type="string", enum={"price_asc","price_desc","rating_desc","newest"})
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success"
     *     )
     * )
     */
    public function index(ProductIndexRequest $request)
    {
        $filterParams = new ProductFilterDTO(
            q: $request->input('q'),
            priceFrom: (float) $request->input('price_from'),
            priceTo: (float) $request->input('price_to'),
            categoryId: (int) $request->input('category_id'),
            inStock: $request->input('in_stock'),
            ratingFrom: (float) $request->input('rating_from'),
            sort: $request->input('sort'),
            page: (int) $request->input('page', 1),
            perPage: (int) $request->input('per_page', 20),
        );

        $result = $this->service->search($filterParams);

        return ProductResource::collection($result);
    }
}
