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
        Schema::create('advising', function (Blueprint $table) {
            $table->id(); 
            $table->BigInteger('user_id');
            $table->BigInteger('diplomaID');
            $table->string('adv_year_level'); 
            $table->string('adv_semester'); 
            $table->string('adv_sy'); 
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
        Schema::dropIfExists('advising');
    }
};
