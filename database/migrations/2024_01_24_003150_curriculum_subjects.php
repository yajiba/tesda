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
        Schema::create('curriculum_subjects', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('diplomaCurriculumID');
            $table->bigInteger('subjectID'); 
            $table->string('semester')->nullable();
            $table->string('year_level')->nullable();
            $table->string('sub_category')->nullable();//resultant, minor, major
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
        //
    }
};
