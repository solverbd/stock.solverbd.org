<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql2')->create('employees', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('emp_id')->unique();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('father_name');
            $table->string('father_nid')->nullable();
            $table->string('mother_name');
            $table->string('mother_nid')->nullable();
            $table->string('birth_date');
            $table->unsignedInteger('gender_id');
            $table->unsignedInteger('religion_id');
            $table->unsignedInteger('blood_group_id');
            $table->unsignedInteger('nationality_id');
            $table->string('nid');
            $table->string('passport')->nullable();
            $table->unsignedInteger('marital_id');
            $table->string('mobile')->unique();
            $table->string('father_mobile')->nullable();
            $table->string('mother_mobile')->nullable();
            $table->string('email')->unique();
            $table->unsignedInteger('department_id');
            $table->unsignedInteger('designation_id');
            $table->string('join_date')->nullable();
            $table->string('end_date')->nullable();
            $table->unsignedInteger('user_id')->nullable();
            $table->string('image')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

            $table->foreign('gender_id')->references('gender_id')->on('solverbd_stock_management_hr.genders')->onDelete('restrict');
            $table->foreign('religion_id')->references('religion_id')->on('solverbd_stock_management_hr.religions')->onDelete('restrict');
            $table->foreign('blood_group_id')->references('blood_group_id')->on('solverbd_stock_management_hr.blood_groups')->onDelete('restrict');
            $table->foreign('nationality_id')->references('nationality_id')->on('solverbd_stock_management_hr.nationalities')->onDelete('restrict');
            $table->foreign('marital_id')->references('marital_id')->on('solverbd_stock_management_hr.marital_statuses')->onDelete('restrict');
            $table->foreign('department_id')->references('department_id')->on('solverbd_stock_management_hr.departments')->onDelete('restrict');
            $table->foreign('designation_id')->references('designation_id')->on('solverbd_stock_management_hr.designations')->onDelete('restrict');



        });
    }
    
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('employees');
    }
}
