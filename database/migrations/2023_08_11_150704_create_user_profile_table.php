<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_profile', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('mobile');
            $table->string('tel');
            $table->string('gender');
            $table->string('civil_status');
            $table->string('nationality');
            $table->date('birthdate');
            $table->string('birth_region');
            $table->string('birth_province');
            $table->string('birth_city');
            $table->string('street');
            $table->string('barangay');
            $table->string('district');
            $table->string('region');
            $table->string('province');
            $table->string('city');
            $table->string('guardian_name');
            $table->string('guardian_address');
            $table->string('educational_att');
            $table->text('classifications')->nullable();
            $table->text('submitted_documents')->nullable();
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
         
        });
        DB::statement("ALTER TABLE user_profile ADD photo MEDIUMBLOB AFTER nationality");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_profile');
    }
};
