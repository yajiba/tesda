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
        Schema::create('qualification_enrollee', function (Blueprint $table) {
                $table->id(); 
                $table->tinyInteger('trainer_qualID');
                $table->tinyInteger('user_id');
                $table->string('scholarship')->nullable();
                $table->tinyInteger('qe_status')->default(1);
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
        Schema::dropIfExists('qualification_enrollee');
    }
};
