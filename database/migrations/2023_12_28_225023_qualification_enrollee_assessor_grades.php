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
        Schema::create('qualification_enrollee_assessor_grades', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->BigInteger('qual_comp_id');
            $table->BigInteger('qual_enrollee_assessor_id');
            //$table->double('grades'); 
            $table->string('remarks');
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
        Schema::dropIfExists('qualification_enrollee_assessor_grades');
    }
};
