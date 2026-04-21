<?php

namespace App\Http\Controllers\Api\v1;

use App\Enum\ProductSortEnum;
use App\Http\Actions\Api\ProductControllerService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\ProductController\StoreRequest;
use App\Http\Requests\Api\v1\ProductController\DestroyRequest;
use App\Http\Requests\Api\v1\ProductController\IndexRequest;
use App\Http\Requests\Api\v1\ProductController\UpdateRequest;
use App\Http\Resources\Api\v1\ProductController\IndexResource;
use App\Http\Resources\Api\v1\ProductController\ShowResource;
use App\Models\Product;

class ProductController extends Controller
{
    public function __construct(
        protected ProductControllerService $service,
    )
    {
        //
    }

    /**
     * @param  IndexRequest $request
     * @return IndexResource
     */
    public function index(
        IndexRequest $request,
    ): IndexResource
    {
        return new IndexResource(
            $this->service->index(
                $request->offset ?? 0,
                $request->limit ?? 20,
                $request->q,
                $request->price_from,
                $request->price_to,
                $request->in_stock,
                $request->category_id,
                $request->rating_from,
                $request->enum('sort', ProductSortEnum::class),
            ),
        );
    }

    /**
     * @param  StoreRequest $request
     * @return ShowResource
     */
    public function store(
        StoreRequest $request,
    ): ShowResource
    {
        return new ShowResource(
            $this->service->store(
                $request->name,
                $request->price,
                $request->category_id,
                $request->in_stock,
                $request->rating,
            )
        );
    }

    /**
     * @param  UpdateRequest    $request
     * @param  Product          $product
     * @return ShowResource
     */
    public function update(
        UpdateRequest   $request,
        Product         $product,
    ): ShowResource
    {
        return new ShowResource(
            $this->service->update(
                $product,
                $request->name,
                $request->price,
                $request->category_id,
                $request->in_stock,
                $request->rating,
            ),
        );
    }

    /**
     * @param  DestroyRequest   $request
     * @param  Product          $product
     * @return void
     */
    public function destroy(
        DestroyRequest  $request,
        Product         $product,
    ): void
    {
        $this->service->destroy(
            $product,
        );
    }
}
