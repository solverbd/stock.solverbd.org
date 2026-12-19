<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePermanentAddressesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql2')->create('permanent_addresses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('emp_id');
            $table->string('street');
            $table->string('city');
            $table->string('zip');
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

            $table->foreign('emp_id')->references('emp_id')->on('solverbd_stock_management_hr.employees')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('permanent_addresses');
    }
}
