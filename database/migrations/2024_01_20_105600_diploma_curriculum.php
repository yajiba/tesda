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
        Schema::create('diploma_curriculum', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('diplomaID');
            $table->date('date_approved')->nullable(); 
            $table->string('sy_first_implemented')->nullable(); 
            $table->string('pqf_level')->nullable();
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
        Schema::dropIfExists('diploma_curriculum');
    }
};
