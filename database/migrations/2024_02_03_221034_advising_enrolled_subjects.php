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
        Schema::create('advising_enrolled_subjects', function (Blueprint $table) {
            $table->id(); 
            $table->BigInteger('advisingID');
            $table->BigInteger('subjectOfferingID');
            $table->BigInteger('grade');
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
        Schema::dropIfExists('advising_enrolled_subjects');
    }
};
