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
        Schema::create('assess_qualifications', function (Blueprint $table) {
            $table->id(); 
            $table->BigInteger('assessorID');
            $table->BigInteger('qualificationID');
            $table->string('accreditation_number'); // sample: CA-FOS0203542326011
            $table->date('date_accreditation')->nullable(); // 
            $table->date('date_expiry')->nullable(); // 
            $table->tinyInteger('aq_status')->default(1);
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
         Schema::dropIfExists('assess_qualifications');
    }
};
