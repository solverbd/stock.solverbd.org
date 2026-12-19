<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDamagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('damages', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('product_id');
            $table->string('barcode');
            $table->unsignedInteger('qty');
            $table->float('purchase_price',11,2)->nullable();
            $table->float('total_amount',11,2)->nullable();
            $table->unsignedInteger('user_id')->nullable();
            $table->timestamps();
            
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('damages');
    }
}
