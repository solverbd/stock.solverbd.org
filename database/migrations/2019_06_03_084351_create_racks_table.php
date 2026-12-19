<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRacksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('racks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('house_no',50)->nullable();
            $table->string('room_no',50)->nullable();
            $table->string('rack_no',50)->nullable();
            $table->tinyInteger('status');
            $table->timestamps();

            //$table->foreign('house_no')->references('house_no')->on('warehouses')->onDelete('restrict');
           // $table->foreign('room_no')->references('room_no')->on('warehouse_rooms')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('racks');
    }
}
