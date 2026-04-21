<?php

namespace App\Http\Actions\Api;

use App\Enum\ProductSortEnum;
use App\Http\Types\ProductIndexType;
use App\Http\Types\ProductShowType;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;

class ProductControllerService
{
    /**
     * @param  int                  $offset
     * @param  int                  $limit
     * @param  string|null          $search
     * @param  float|null           $priceFrom
     * @param  float|null           $priceTo
     * @param  int|null             $inStock
     * @param  int|null             $categoryID
     * @param  float|null           $ratingFrom
     * @param  ProductSortEnum|null $sort
     * @return ProductIndexType
     */
    public function index(
        int                     $offset,
        int                     $limit,
        string|null             $search = null,
        float|null              $priceFrom = null,
        float|null              $priceTo = null,
        int|null                $inStock = null,
        int|null                $categoryID = null,
        float|null              $ratingFrom = null,
        ProductSortEnum|null    $sort = null,
    ): ProductIndexType
    {
        $query = Product::query()
            /* Поиск по названию */
            ->when($search, fn (Builder|Product $query) => $query->where('products.name', 'like', "%$search%"))
            /* Фильтр по цене снизу */
            ->when($priceFrom, fn (Builder|Product $query) => $query->where('products.price', '>=', $priceFrom))
            /* Фильтр по цене сверху */
            ->when($priceTo, fn (Builder|Product $query) => $query->where('products.price', '<=', $priceTo))
            /* Фильтр по наличию */
            ->when($inStock !== null, fn (Builder|Product $query) => $query->where('products.in_stock', $inStock))
            /* Фильтр по категории */
            ->when($categoryID, fn (Builder|Product $query) => $query->where('products.category_id', $categoryID))
            /* Фильтр по рейтингу от */
            ->when($ratingFrom, fn (Builder|Product $query) => $query->where('products.rating', '>=', $ratingFrom))

            /* Сортировка от новых к старым */
            ->when($sort == ProductSortEnum::NEWEST, fn (Builder|Product $query) => $query
                ->orderBy('products.created_at', 'desc')
            )
            /* Сортировка по возрастанию цены */
            ->when($sort == ProductSortEnum::PRICE_ASC, fn (Builder|Product $query) => $query
                ->orderBy('products.price', 'asc')
            )
            /* Сортировка по убыванию цены */
            ->when($sort == ProductSortEnum::PRICE_DESC, fn (Builder|Product $query) => $query
                ->orderBy('products.price', 'desc')
            )
            /* Сортировка по убыванию рейтинга */
            ->when($sort == ProductSortEnum::RATING_DESC, fn (Builder|Product $query) => $query
                ->orderBy('products.rating', 'desc')
            );

        $total = $query->count();
        $list = $query
            ->offset($offset)
            ->limit($limit)
            ->with([
                'category',
            ])
            ->get();

        return new ProductIndexType(
            $list,
            $total,
        );
    }

    /**
     * @param  string   $name
     * @param  float    $price
     * @param  int      $categoryID
     * @param  bool     $inStock
     * @param  float    $rating
     * @return ProductShowType
     */
    public function store(
        string  $name,
        float   $price,
        int     $categoryID,
        bool    $inStock,
        float   $rating,
    ): ProductShowType
    {
        $product = Product::create([
            'name'          => $name,
            'price'         => $price,
            'category_id'   => $categoryID,
            'in_stock'      => $inStock,
            'rating'        => $rating,
        ]);

        return new ProductShowType(
            $product,
        );
    }

    /**
     * @param  Product $product
     * @return ProductShowType
     */
    public function show(
        Product $product,
    ): ProductShowType
    {
        return new ProductShowType(
            $product->fresh(),
        );
    }

    /**
     * @param  Product  $product
     * @param  string   $name
     * @param  float    $price
     * @param  int      $categoryID
     * @param  bool     $inStock
     * @param  float    $rating
     * @return ProductShowType
     */
    public function update(
        Product $product,
        string  $name,
        float   $price,
        int     $categoryID,
        bool    $inStock,
        float   $rating,
    ): ProductShowType
    {
        $product
            ->setAttribute('name', $name)
            ->setAttribute('price', $price)
            ->setAttribute('category_id', $categoryID)
            ->setAttribute('in_stock', $inStock)
            ->setAttribute('rating', $rating)
            ->save();

        return $this->show($product);
    }

    /**
     * @param  Product $product
     * @return void
     */
    public function destroy(
        Product $product,
    ): void
    {
        $product->delete();
    }
}
