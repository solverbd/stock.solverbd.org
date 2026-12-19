<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePurchaseMastersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_masters', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('purchase_master_id',100);
            $table->unsignedInteger('purchase_by');
            $table->unsignedInteger('supplier_id')->nullable();
            $table->date('date');
            $table->float('sub_total',11,2);
            $table->float('vat',11,2)->nullable();
            $table->float('vat_amount',11,2)->nullable();
            $table->float('tax',11,2)->nullable();
            $table->float('tax_amount',11,2)->nullable();
            $table->float('net_amount',11,2);
            $table->float('paid_amount',11,2);
            $table->float('return_amount',11,2)->default(0.00);
            $table->float('due_amount',11,2)->default(0.00);
            $table->float('total_unit',11,2)->nullable();
            $table->float('total_profit',11,2)->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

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
        Schema::dropIfExists('purchase_masters');
    }
}
