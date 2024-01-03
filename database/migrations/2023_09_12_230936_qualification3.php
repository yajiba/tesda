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
        Schema::create('qualification', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('qual_code')->nullable();
            $table->string('qual_description')->nullable();
            $table->string('nc_type')->nullable();
            $table->string('nominal_hours')->nullable();
            $table->string('actual_hours')->nullable();
            $table->tinyInteger('qual_status')->default(1);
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
        Schema::dropIfExists('qualification');
    }
};
