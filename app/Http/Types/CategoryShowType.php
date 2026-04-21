<?php

namespace App\Http\Types;

use App\Models\Category;

class CategoryShowType
{
    public function __construct(
        public Category $category,
    )
    {
        //
    }
}
