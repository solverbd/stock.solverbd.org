<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSuppliersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('supplier_id')->unique();
            $table->string('supplier_type')->nullable();
            $table->unsignedInteger('users_id')->nullable();
            $table->string('company_name')->nullable();
            $table->string('SyName')->nullable();
            $table->string('office_phone')->nullable();
            $table->string('supplier_phone')->nullable();
            $table->string('com_email')->nullable();
            $table->string('com_fax')->nullable();
            $table->string('com_website')->nullable();
            $table->string('com_rank')->nullable();
            $table->string('address')->nullable();
            $table->string('street')->nullable();
            $table->string('city')->nullable();
            $table->string('zip')->nullable();
            $table->string('country')->nullable();
            $table->string('image')->nullable();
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
        Schema::dropIfExists('suppliers');
    }
}
