<?php

namespace App\Http\Resources\Api\v1\Components;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read Product|null $resource
 */
class ProductComponent extends JsonResource
{
    public function __construct(Product|null $resource)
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
            'id'            => $this->resource->id,
            'name'          => $this->resource->name,
            'price'         => $this->resource->price,
            'category_id'   => $this->resource->category_id,
            'in_stock'      => $this->resource->in_stock,
            'rating'        => round($this->resource->rating, 1),
            'created_at'    => $this->resource->created_at,
            'updated_at'    => $this->resource->updated_at,
            $this->mergeWhen($this->resource->relationLoaded('category'), fn () => [
                'category' => new CategoryComponent($this->resource->category),
            ]),
        ];
    }
}
