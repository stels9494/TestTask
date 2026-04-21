<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Actions\Api\CategoryControllerService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\CategoryController\DestroyRequest;
use App\Http\Requests\Api\v1\CategoryController\UpdateRequest;
use App\Http\Requests\Api\v1\CategoryController\IndexRequest;
use App\Http\Requests\Api\v1\CategoryController\StoreRequest;
use App\Http\Resources\Api\v1\CategoryController\IndexResource;
use App\Http\Resources\Api\v1\CategoryController\ShowResource;
use App\Models\Category;

class CategoryController extends Controller
{
    public function __construct(
        protected CategoryControllerService $service,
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
            )
        );
    }

    /**
     * @param  UpdateRequest    $request
     * @param  Category         $category
     * @return ShowResource
     */
    public function update(
        UpdateRequest   $request,
        Category        $category,
    ): ShowResource
    {
        return new ShowResource(
            $this->service->update(
                $category,
                $request->name,
            )
        );
    }

    /**
     * @param  DestroyRequest   $request
     * @param  Category         $category
     * @return void
     */
    public function destroy(
        DestroyRequest  $request,
        Category        $category,
    ): void
    {
        $this->service->destroy(
            $category,
        );
    }
}
