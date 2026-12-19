<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('product_id')->unique();
            $table->unsignedInteger('barcode')->unique();
            $table->string('product_unit')->nullable();
            $table->unsignedInteger('sell_percentage')->nullable();
            $table->unsignedInteger('brand_id')->nullable();
            $table->unsignedInteger('sub_category_id');
            $table->unsignedInteger('user_id')->nullable();
            $table->string('product_name');
            $table->longText('description',100);
            $table->string('image',50);
            $table->tinyInteger('status');
            $table->timestamps();

            $table->foreign('brand_id')->references('brand_id')->on('brands')->onDelete('restrict');
            $table->foreign('sub_category_id')->references('sub_cat_id')->on('sub_categories')->onDelete('restrict');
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
}
