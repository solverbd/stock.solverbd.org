<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSaleMastersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sale_masters', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('sale_master_id',100)->unique();
            $table->unsignedInteger('sale_by');
            $table->date('date');
            $table->unsignedInteger('customer_id');
            $table->float('sub_total',11,2);
            $table->float('vat',11,2)->nullable();
            $table->float('vat_amount',11,2)->nullable();
            $table->float('tax',11,2)->nullable();
            $table->float('tax_amount',11,2)->nullable();
            $table->float('discount',11,2)->nullable();
            $table->float('net_amount',11,2);
            $table->float('paid_amount',11,2);
            $table->float('return_amount',11,2);
            $table->float('due_amount',11,2);
            $table->string('sale_type')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

            $table->foreign('customer_id')->references('customer_id')->on('customers')->onDelete('restrict');

        });
    }



    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sale_masters');
    }
}
