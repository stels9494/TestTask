<?php

namespace App\Http\Resources\Api\v1\CategoryController;

use App\Http\Resources\Api\v1\Components\CategoryComponent;
use App\Http\Types\CategoryShowType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read CategoryShowType $resource
 */
class ShowResource extends JsonResource
{
    public function __construct(CategoryShowType $resource)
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
            'category' => new CategoryComponent($this->resource->category),
        ];
    }
}
