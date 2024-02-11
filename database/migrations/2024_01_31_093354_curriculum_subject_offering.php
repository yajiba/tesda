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
        Schema::create('curriculum_subject_offering', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('diplomaCurriculumID');
            $table->bigInteger('subjectID'); 
            $table->string('trainerID');
            $table->string('section');
            $table->string('semester');
            $table->string('sy');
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
        Schema::dropIfExists('curriculum_subject_offering');
    }
};
