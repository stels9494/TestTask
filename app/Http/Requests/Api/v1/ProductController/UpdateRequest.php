<?php

namespace App\Http\Requests\Api\v1\ProductController;

use App\Models\Product;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @property-read Product   $product
 * @property-read string    $name
 * @property-read float     $price
 * @property-read int       $category_id
 * @property-read bool      $in_stock
 * @property-read float     $rating
 */
class UpdateRequest extends FormRequest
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
            'name' => [
                'bail',
                'required',
                'string',
                'between:1,255',
            ],
            'price' => [
                'bail',
                'required',
                'decimal:0,2',
                'between:0,999999',
            ],
            'category_id' => [
                'bail',
                'required',
                'integer',
                'exists:categories,id',
            ],
            'in_stock' => [
                'bail',
                'required',
                'boolean',
            ],
            'rating' => [
                'bail',
                'required',
                'numeric',
                'between:0,5',
            ],
        ];
    }

    public function attributes(): array
    {
        return (array) __('attributes.'.static::class);
    }
}
