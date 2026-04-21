<?php

namespace App\Http\Actions\Api;

use App\Http\Types\CategoryIndexType;
use App\Http\Types\CategoryShowType;
use App\Models\Category;

class CategoryControllerService
{
    /**
     * @param  int $offset
     * @param  int $limit
     * @return CategoryIndexType
     */
    public function index(
        int $offset,
        int $limit,
    ): CategoryIndexType
    {
        $query = Category::query();
        $total = $query->count();
        $list = $query
            ->offset($offset)
            ->limit($limit)
            ->get();
        return new CategoryIndexType(
            $list,
            $total,
        );
    }

    /**
     * @param  string $name
     * @return CategoryShowType
     */
    public function store(
        string $name,
    ): CategoryShowType
    {
        $category = Category::create([
            'name' => $name,
        ]);
        return $this->show(
            $category,
        );
    }

    /**
     * @param  Category $category
     * @return CategoryShowType
     */
    public function show(
        Category $category,
    ): CategoryShowType
    {
        return new CategoryShowType(
            $category->fresh(),
        );
    }

    /**
     * @param  Category $category
     * @param  string   $name
     * @return CategoryShowType
     */
    public function update(
        Category    $category,
        string      $name,
    ): CategoryShowType
    {
        $category
            ->setAttribute('name', $name)
            ->save();

        return $this->show($category);
    }

    /**
     * @param  Category $category
     * @return void
     */
    public function destroy(
        Category $category,
    ): void
    {
        $category->delete();
    }
}
