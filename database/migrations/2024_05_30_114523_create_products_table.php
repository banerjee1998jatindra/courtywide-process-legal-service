<?php

use App\Models\Product;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('category_id');
            $table->string('sub_category_id')->nullable();
            $table->string('added_by')->nullable();
            $table->text('name')->nullable();
            $table->text('title')->nullable();
            $table->text('description')->nullable();
            $table->text('short_description')->nullable();
            $table->string('featured_img')->nullable();
            $table->string('price')->nullable();
            $table->string('discount')->nullable();
            $table->string('delivery_charge')->nullable();
            $table->string('gallery')->nullable();
            $table->string('sku_code')->nullable();
            $table->string('video')->nullable();
            $table->text('website_link')->nullable();
            $table->string('no_in_stock')->nullable();
            $table->string('stock_status')->nullable();
            $table->text('slug')->nullable();
            $table->string('rating')->default('0');
            $table->text('tags')->nullable();
            $table->text('weight')->nullable();
            $table->text('length')->nullable();
            $table->text('width')->nullable();
            $table->text('height')->nullable();
            $table->string('status')->default(Product::STATUS_ACTIVE);
            $table->text('features')->nullable();
            $table->text('color_added')->nullable();
            $table->text('qty_check')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
};
