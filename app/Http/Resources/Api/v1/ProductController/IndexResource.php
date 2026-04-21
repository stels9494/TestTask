<?php

namespace App\Http\Resources\Api\v1\ProductController;

use App\Http\Resources\Api\v1\Components\ProductComponent;
use App\Http\Types\ProductIndexType;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read ProductIndexType $resource
 */
class IndexResource extends JsonResource
{
    public function __construct(ProductIndexType $resource)
    {
        parent::__construct($resource);
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'list'  => ProductComponent::collection($this->resource->products),
            'total' => $this->resource->total,
        ];
    }
}
