<?php

namespace App\Http\Types;

use App\Models\Product;

class ProductShowType
{
    public function __construct(
        public Product $product,
    )
    {
        //
    }
}
