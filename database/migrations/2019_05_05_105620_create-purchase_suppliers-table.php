<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePurchaseSuppliersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_suppliers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('purchase_master_id')->nullable();
            $table->unsignedInteger('supplier_id')->nullable();
            $table->date('date');
            $table->float('sub_total',11,2);
            $table->float('vat',11,2);
            $table->float('vat_amount',11,2);
            $table->float('net_amount',11,2);
            $table->float('paid_amount',11,2);
            $table->float('due_amount',11,2);
            $table->float('return_amount',11,2);
            $table->timestamps();

            $table->foreign('supplier_id')->references('supplier_id')->on('suppliers')->onDelete('restrict');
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
        Schema::dropIfExists('purchase_suppliers');
    }
}
