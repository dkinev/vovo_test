<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->string('name'); // индекс добавим отдельно
            $table->decimal('price', 10, 2);

            $table->foreignId('category_id')
                ->constrained('categories')
                ->cascadeOnDelete();

            $table->boolean('in_stock')->default(true);
            $table->float('rating')->default(0);

            $table->timestamps();

            $table->index('price', 'idx_products_price');
            $table->index('category_id', 'idx_products_category');
            $table->index('rating', 'idx_products_rating');
            $table->index('in_stock', 'idx_products_in_stock');

            // Поиск по имени (LIKE)
            $table->fullText('name', 'idx_products_name');

            // Частый кейс: category + price (фильтр + сортировка)
            $table->index(['category_id', 'price'], 'idx_products_category_price');

            // Частый кейс: in_stock + price
            $table->index(['in_stock', 'price'], 'idx_products_stock_price');

            // Сортировка по дате
            $table->index('created_at', 'idx_products_created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
