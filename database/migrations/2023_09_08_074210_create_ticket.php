<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTicket extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->string('ticket_id');
            $table->primary('ticket_id');
            $table->string('account_number');
            $table->string('account_name');
            // $table->string('email');
            $table->string('phone_number');
            $table->longText('address')->nullable();
            // $table->text('title');
            // $table->enum('type', ['Bugs', 'Concern']);
            // $table->enum('area', ['cluster1', 'cluster2']);
            $table->string('area');
            $table->enum('category', ['No Internet Connection']);
            $table->longText('description');
            $table->string('modem_picture');
            $table->longText('timing')->nullable();
            $table->enum('status', ['Pending', 'Resolved', 'Archived'])->default('Pending');
            $table->longText('feedback')->nullable();
            $table->longText('remarks')->nullable();
            $table->number('ratings')->nullable();
            $table->string('updated_by')->nullable();
            $table->string('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tickets');
    }
}
