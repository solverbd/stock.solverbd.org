<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateWarehouseRoomsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warehouse_rooms', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('house_no',50)->nullable();
            $table->string('room_no',50)->unique()->nullable();
            $table->unsignedInteger('user_id')->nullable();
            $table->tinyInteger('status')->nullable();
            $table->timestamps();

           //$table->foreign('house_no')->references('house_no')->on('warehouses')->onDelete('restrict');
           

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('warehouse_rooms');
    }
}
