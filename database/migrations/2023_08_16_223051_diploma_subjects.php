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
        Schema::create('diploma_subjects', function (Blueprint $table) {
            $table->bigIncrements('dipsubj_id');
            $table->integer('id')->nullable();
            $table->integer('subj_id')->nullable();
            $table->tinyInteger('dipsubj_status')->default(1);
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
        Schema::dropIfExists('diploma_subjects');
    }
};
