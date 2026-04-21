<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('')->index();
            $table->decimal('price')->default(0);
            $table->foreignId('category_id')->constrained('categories');
            $table->boolean('in_stock')->default(false)->comment('В наличии');
            $table->float('rating')->default(0)->comment('Рейтинг 0-5');
            $table->timestamps();
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
