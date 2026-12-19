<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReturnCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('return_customers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('sale_master_id',100);
            $table->unsignedInteger('customer_id');
            $table->string('product_id');
            $table->unsignedInteger('user_id')->nullable();
            $table->date('date');
            $table->unsignedInteger('qty');
            $table->float('price',11,2);
            $table->float('total_amount',11,2);
            $table->string('return_type');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

            
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('restrict');
            //$table->foreign('sale_master_id')->references('sale_master_id')->on('sale_masters')->onDelete('restrict');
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
        Schema::dropIfExists('return_customers');
    }
}
