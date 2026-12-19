<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateWarehousesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('house_no',50);
            $table->string('warehouse_name',100);
            $table->string('address',100)->nullable();
            $table->unsignedInteger('total_room',11)->nullable();
            $table->unsignedInteger('user_id')->nullable();
            $table->tinyInteger('status')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouses', function (Blueprint $table) {
            Schema::dropIfExists('warehouses');
        });
    }
}
