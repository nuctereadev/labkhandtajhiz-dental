<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general');
            $table->timestamps();
        });

        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('tag')->nullable();
            $table->text('title')->nullable();
            $table->text('text')->nullable();
            $table->string('price_from')->nullable();
            $table->string('button_label')->nullable();
            $table->string('link')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('stories', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('image')->nullable();
            $table->string('link')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('items_label')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_best')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('products_label')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('image')->nullable();
            $table->unsignedBigInteger('price');
            $table->unsignedBigInteger('old_price')->nullable();
            $table->unsignedTinyInteger('discount')->nullable();
            $table->unsignedTinyInteger('sold_percent')->default(0);
            $table->string('avail_label')->nullable();
            $table->string('chips')->nullable();
            $table->string('period')->default('week');
            $table->boolean('is_new')->default(false);
            $table->boolean('is_amazing')->default(false);
            $table->boolean('is_deal')->default(false);
            $table->string('rating')->default('۴٫۸');
            $table->unsignedInteger('votes')->default(0);
            $table->unsignedInteger('stock')->default(50);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('location')->default('top');
            $table->string('theme')->nullable();
            $table->string('tag')->nullable();
            $table->text('title')->nullable();
            $table->text('text')->nullable();
            $table->string('price_label')->nullable();
            $table->string('chips')->nullable();
            $table->string('button_label')->nullable();
            $table->string('button_style')->nullable();
            $table->string('link')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('specialties', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('items_label')->nullable();
            $table->foreignId('featured_product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->foreignId('mini1_id')->nullable()->constrained('products')->nullOnDelete();
            $table->foreignId('mini2_id')->nullable()->constrained('products')->nullOnDelete();
            $table->foreignId('mini3_id')->nullable()->constrained('products')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('excerpt')->nullable();
            $table->longText('body')->nullable();
            $table->string('category')->nullable();
            $table->string('image')->nullable();
            $table->string('author')->nullable();
            $table->string('date_label')->nullable();
            $table->string('read_label')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique();
            $table->string('customer_name');
            $table->string('phone');
            $table->string('city')->nullable();
            $table->string('postal_code')->nullable();
            $table->text('address');
            $table->text('note')->nullable();
            $table->unsignedBigInteger('subtotal');
            $table->unsignedBigInteger('shipping');
            $table->unsignedBigInteger('total');
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->unsignedBigInteger('price');
            $table->unsignedInteger('qty');
            $table->unsignedBigInteger('total');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['order_items', 'orders', 'articles', 'specialties', 'banners', 'products', 'brands', 'categories', 'stories', 'hero_slides', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
