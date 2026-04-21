<?php

namespace App\Http\Resources\Api\v1\ProductController;

use App\Http\Resources\Api\v1\Components\ProductComponent;
use App\Http\Types\ProductShowType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read ProductShowType $resource
 */
class ShowResource extends JsonResource
{
    public function __construct(ProductShowType $resource)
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
            'product' => new ProductComponent($this->resource->product),
        ];
    }
}
