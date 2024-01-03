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
        Schema::create('trainer_assessor_nttc', function (Blueprint $table) {
            $table->id(); 
            $table->BigInteger('trainer_assessor_ID');
            $table->BigInteger('qualificationID');
            $table->string('owner_type')->nullable();//assessor || trainer
            $table->string('certificate_no')->default(1); 
            $table->date('issued_on')->nullable(); 
            $table->date('valid_until')->nullable(); 
            $table->string('level')->nullable(); 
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
        Schema::dropIfExists('trainer_assessor_nttc');
    }
};
