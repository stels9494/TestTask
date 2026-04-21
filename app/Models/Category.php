<?php

namespace App\Models;

use App\Models\Traits\PHPDocModelTrait;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property-read Collection<Product> $products
 */
class Category extends Model
{
    use PHPDocModelTrait;

    public $timestamps = false;
    public $guarded = [];

    /********** RELATIONSHIPS START **********/

    /**
     * @return HasMany|Product
     */
    public function products(): HasMany|Product
    {
        return $this->hasMany(Product::class);
    }

    /********** RELATIONSHIPS FINISH **********/

    public function delete()
    {
        $this->products()->delete();
        return parent::delete();
    }
}
