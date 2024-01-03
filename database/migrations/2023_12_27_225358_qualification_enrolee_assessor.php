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
        Schema::create('qualification_enrollee_assessor', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('qual_enrollee_id');
            $table->string('assessor_id'); 
            $table->tinyInteger('qual_enrollee_status')->default(1);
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
        Schema::dropIfExists('qualification_enrollee_assessor');
    }
};
