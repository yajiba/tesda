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
        Schema::create('trainer_assessor_tmc', function (Blueprint $table) {
            $table->id(); 
            $table->BigInteger('trainer_assessor_tmcID');
            $table->string('owner_type')->nullable();//assessor || trainer
            $table->string('certificate_no')->nullable(); 
            $table->date('issued_on')->nullable(); 
            $table->date('valid_until')->nullable(); 
            $table->string('level')->nullable(); //Trainers Methodoloy Certificate I or II or III
            $table->tinyInteger('ta_status')->default(1);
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
        Schema::dropIfExists('trainer_assessor_tmc');
    }
};
