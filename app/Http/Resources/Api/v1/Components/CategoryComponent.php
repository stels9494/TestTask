<?php

namespace App\Http\Resources\Api\v1\Components;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read Category|null $resource
 */
class CategoryComponent extends JsonResource
{
    public function __construct(Category|null $resource)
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
            'id'    => $this->resource->id,
            'name'  => $this->resource->name,
            $this->mergeWhen($this->resource->relationLoaded('products'), fn () => [
                'products' => ProductComponent::collection($this->resource->products),
            ]),
        ];
    }
}
