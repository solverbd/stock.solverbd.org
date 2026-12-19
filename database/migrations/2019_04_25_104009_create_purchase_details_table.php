<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePurchaseDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('purchase_master_id',100)->nullable();
            $table->string('product_id');
            $table->unsignedInteger('supplier_id')->nullable();
            $table->string('barcode',);
            $table->date('date')->nullable();
            $table->unsignedInteger('qty');
            $table->unsignedInteger('countdown_qty');
            $table->float('total_amount',11,2)->nullable();   
            $table->float('purchase_price',11,2);
            $table->unsignedInteger('status')->default(1);
            $table->timestamps();

            $table->foreign('supplier_id')->references('supplier_id')->on('suppliers')->onDelete('restrict');
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('restrict');
            //$table->foreign('purchase_master_id')->references('purchase_master_id')->on('purchase_masters')->onDelete('restrict');
        });
    }



    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('purchase_details');
    }
}
