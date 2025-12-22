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
        Schema::create('trainer_qualifications', function (Blueprint $table) {
            $table->id(); 
            $table->BigInteger('trainerID');
            $table->BigInteger('qualificationID');
            $table->tinyInteger('tq_status')->default(1);
            $table->tinyInteger('tq_type')->default(1); //1=taugh ("Handled Subjects") | 2=took ("Educ Background")
            $table->string('category')->nullable(); //1=Mobile Training Program | 2=Institution-based Training
            $table->date('date_started')->nullable(); // Date started
            $table->date('date_finished')->nullable(); // Date finished
            $table->date('date_assessment')->nullable(); // Date Assessment
            $table->string('sy')->nullable(); //school year
            $table->string('area_conducted')->nullable(); // Area conducted
            $table->string('learning_delivery')->nullable(); // Learning delivery
            $table->string('COCorComplete')->nullable();// COC or Complete
            $table->string('COCdetails')->nullable(); 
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
        Schema::dropIfExists('trainer_qualifications');
    }
};
