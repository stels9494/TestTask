<?php

namespace App\Http\Types;

use App\Models\Category;
use Illuminate\Support\Collection;

/**
 * @property-read Collection<Category> $categories
 */
class CategoryIndexType
{
    public function __construct(
        public Collection   $categories,
        public int          $total,
    )
    {
        //
    }
}
