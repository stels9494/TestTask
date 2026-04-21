<?php

namespace App\Http\Resources\Api\v1\CategoryController;

use App\Http\Resources\Api\v1\Components\CategoryComponent;
use App\Http\Types\CategoryIndexType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read CategoryIndexType $resource
 */
class IndexResource extends JsonResource
{
    public function __construct(CategoryIndexType $resource)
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
            'list'  => CategoryComponent::collection($this->resource->categories),
            'total' => $this->resource->total,
        ];
    }
}
