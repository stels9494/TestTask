<?php

namespace App\Http\Types;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * @property-read Collection<Product> $products
 */
class ProductIndexType
{
    public function __construct(
        public Collection   $products,
        public int          $total,
    )
    {
        //
    }
}
