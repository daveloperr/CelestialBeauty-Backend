<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->string('user_id');
            $table->string('employee_id')->nullable();
            $table->string('username')->nullable();
            $table->string('full_name');
            $table->longText('full_name_raw');
            $table->string('birthdate');
            $table->string('nationality');
            $table->string('employee_type');
            $table->enum('gender', ['Female', 'Male']);
            $table->enum('civil_status', ['Single', 'Married', 'Divorced', 'Windowed', 'Seperated']);
            $table->string('religion');
            $table->string('password');
            $table->string('contactEmail')->unique();
            $table->string('mobile_no');
            $table->enum('status', ['active', 'inactive'])->default('inactive');
            $table->string('telephone_no');
            $table->longText('address');
            $table->text('govern_info');
            $table->text('contact_person');
            $table->longText('edu_background');
            $table->string('role_id');
            $table->string('department_id');
            $table->string('designation_id');
            $table->string('profile_image');
            $table->unsignedBigInteger('generated_code')->nullable();
            $table->string('reset_password_token')->nullable();
            $table->integer('sl')->default('3');
            $table->integer('vl')->default('5');
            $table->string('cluster_id')->nullable();
            $table->primary('user_id');
            $table->string('added_by');
            $table->string('updated_by');
            $table->string('deleted_by')->nullable();
            $table->longText('delete_remarks')->nullable();
            $table->timestamp('last_login');
            $table->softDeletes();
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
        Schema::dropIfExists('users');
    }
}
