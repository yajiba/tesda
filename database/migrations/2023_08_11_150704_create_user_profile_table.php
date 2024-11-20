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
            $table->string('uli');
            $table->string('mobile');
            $table->string('tel')->nullable();
            $table->string('gender');
            $table->string('civil_status');
            $table->string('nationality');
            $table->date('birthdate');
            $table->string('birth_region');
            $table->string('birth_province');
            $table->string('birth_city');
            $table->string('birth_postal');
            $table->string('street');
            $table->string('region');
            $table->string('province');
            $table->string('city');
            $table->string('barangay');
            $table->string('postal');/*
            $table->string('add_region');
            $table->string('add_province');
            $table->string('add_city');
            $table->string('add_barangay');
            $table->string('address'); */
            $table->string('full_address');
            $table->string('guardian_name');
            $table->string('guardian_address');
            $table->string('educational_att');
            $table->string('last_school_att')->nullable();
            $table->string('last_school_att_year')->nullable();
            $table->string('elementary');
            $table->integer('elem_year_graduated');
            $table->string('highschool');
            $table->integer('high_year_graduated');
            $table->text('classifications')->nullable();
            $table->text('other_class_desc')->nullable();
            $table->text('submitted_documents')->nullable();
            $table->text('other_doc_desc')->nullable();
            $table->text('doc_tor_desc')->nullable();
            $table->text('doc_note_desc')->nullable();
            $table->text('remarks')->nullable();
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
