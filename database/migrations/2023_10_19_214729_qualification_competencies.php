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
        Schema::create('qualification_competencies', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('qual_id')->nullable();
            $table->string('comp_category')->nullable(); //Basic || Common || Core ||
            $table->string('comp_desc')->nullable();
            $table->tinyInteger('comp_status')->default(1);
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
        Schema::dropIfExists('qualification_competencies');
    }
};
