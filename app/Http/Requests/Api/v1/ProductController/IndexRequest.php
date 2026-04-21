<?php

namespace App\Http\Requests\Api\v1\ProductController;

use App\Enum\ProductSortEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

/**
 * @property-read string|null   $q
 * @property-read float|null    $price_from
 * @property-read float|null    $price_to
 * @property-read bool|int|null $in_stock
 * @property-read int|null      $category_id
 * @property-read float|null    $rating_from
 * @property-read int|null      $offset
 * @property-read int|null      $limit
 * @property-read string|null   $sort
 */
class IndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'offset' => [
                'bail',
                'nullable',
                'integer',
                'min:0',
            ],
            'limit' => [
                'bail',
                'nullable',
                'integer',
                'between:1,500',
            ],
            'q' => [
                'bail',
                'nullable',
                'string',
                'max:50',
            ],
            'price_from' => [
                'bail',
                'nullable',
                'decimal:0,2',
            ],
            'price_to' => [
                'bail',
                'nullable',
                'decimal:0,2',
                Rule::when(
                    filled($this->price_from),
                    [
                        'gte:price_from',
                    ],
                )
            ],
            'in_stock' => [
                'bail',
                'nullable',
                'boolean',
            ],
            'category_id' => [
                'bail',
                'nullable',
                'integer',
                'exists:categories,id',
            ],
            'rating_from' => [
                'bail',
                'nullable',
                'numeric',
                'between:0,5',
            ],
            'sort' => [
                'bail',
                'nullable',
                'string',
                new Enum(ProductSortEnum::class),
            ],
        ];
    }

    public function attributes(): array
    {
        return (array) __('attributes.'.static::class);
    }
}
