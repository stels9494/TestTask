<?php

namespace App\Models;

use App\Models\Traits\PHPDocModelTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int                $id
 * @property string             $name = ''
 * @property float              $price = 0
 * @property int                $category_id
 * @property bool               $in_stock = false
 * @property float              $rating = 0
 * @property Carbon|null        $created_at
 * @property Carbon|null        $updated_at
 * @property-read Category|null $category
 */
class Product extends Model
{
    use PHPDocModelTrait;

    protected $guarded = [];
    protected $casts = [
        'in_stock' => 'boolean',
    ];

    /********** RELATIONSHIPS START **********/

    /**
     * @return BelongsTo|Category
     */
    public function category(): BelongsTo|Category
    {
        return $this->belongsTo(Category::class);
    }

    /********** RELATIONSHIPS FINISH **********/
}
