<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProductStocksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_stocks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('product_id');
            $table->unsignedInteger('barcode');
            $table->unsignedInteger('user_id')->nullable();
            
            $table->unsignedInteger('supplier_id')->nullable();
            $table->unsignedInteger('qty');
            $table->unsignedInteger('sale_qty')->nullable();
            $table->unsignedInteger('damage_qty')->nullable();
            $table->float('purchase_price',11,2);
           
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('restrict');
            $table->foreign('barcode')->references('barcode')->on('products')->onDelete('restrict');
            $table->foreign('supplier_id')->references('supplier_id')->on('suppliers')->onDelete('restrict');
        });
    }

 

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_stocks');
    }
}
