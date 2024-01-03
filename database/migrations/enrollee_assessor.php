<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enrollee_assessor', function (Blueprint $table) {
            $table->id(); 
            $table->string('enrolleeID');
            $table->string('assessorID')->nullable(); 
            $table->string('a_lname');
            $table->string('a_email')->unique(); 
            $table->string('a_password'); 
            $table->tinyInteger('a_status')->default(1);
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
        Schema::dropIfExists('assessor');
    }
};
