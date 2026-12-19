<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSaleDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sale_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('sale_master_id',100);
            $table->string('product_id');
            $table->unsignedInteger('qty');
            $table->string('barcode')->nullable();
            $table->float('price',11,2);
            $table->float('total_amount',11,2);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

            $table->foreign('sale_master_id')->references('sale_master_id')->on('sale_masters')->onDelete('restrict');
        });
    }



    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sale_details');
    }
}
