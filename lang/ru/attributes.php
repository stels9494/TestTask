<?php
return [
    \App\Http\Requests\Api\v1\ProductController\IndexRequest::class => [
        'offset'        => '"Смещение пагинации"',
        'limit'         => '"Кол-во записей"',
        'q'             => '"Поисковая строка"',
        'price_from'    => '"Цена от"',
        'price_to'      => '"Цена до"',
        'in_stock'      => '"В наличии"',
        'category_id'   => '"Категория"',
        'rating_from'   => '"Рейтинг от"',
        'sort'          => '"Тип сортировки"',
    ],

    \App\Http\Requests\Api\v1\ProductController\StoreRequest::class => [
        'name'          => '"Название товара"',
        'price'         => '"Цена товара"',
        'category_id'   => '"Категория товара"',
        'in_stock'      => '"Наличие товара"',
        'rating'        => '"Рейтинг товара"',
    ],
    \App\Http\Requests\Api\v1\ProductController\UpdateRequest::class => [
        'name'          => '"Название товара"',
        'price'         => '"Цена товара"',
        'category_id'   => '"Категория товара"',
        'in_stock'      => '"Наличие товара"',
        'rating'        => '"Рейтинг товара"',
    ],
    \App\Http\Requests\Api\v1\CategoryController\IndexRequest::class => [

    ],
    \App\Http\Requests\Api\v1\CategoryController\StoreRequest::class => [
        'name' => '"Название категории"',
    ],
    \App\Http\Requests\Api\v1\CategoryController\UpdateRequest::class => [
        'name' => '"Название категории"',
    ],
];
