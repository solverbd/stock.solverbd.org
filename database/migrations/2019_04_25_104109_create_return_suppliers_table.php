<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReturnSuppliersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('return_suppliers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('purchase_master_id',100);
            $table->unsignedInteger('supplier_id');
            $table->string('product_id');
            $table->date('date');
            $table->unsignedInteger('qty');
            $table->float('purchase_price',11,2);
            $table->float('total_amount',11,2);
            $table->string('return_type');
            $table->tinyInteger('status')->default(1);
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
        Schema::dropIfExists('return_suppliers');
    }
}
