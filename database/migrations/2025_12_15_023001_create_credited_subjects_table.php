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
        Schema::create('credited_subjects', function (Blueprint $table) {
            $table->id();
            $table->BigInteger('user_id'); // Student who has the credited subject
            $table->BigInteger('subjectID'); // Subject being credited
            $table->BigInteger('grade'); // Grade received for the credited subject
            $table->string('semester')->nullable(); // Semester when credited
            $table->string('sy')->nullable(); // School year when credited
            $table->string('source')->nullable(); // Source of credit (e.g., "Transfer", "AP", "Previous School")
            $table->text('remarks')->nullable(); // Additional notes or remarks
            $table->BigInteger('processed_by')->nullable(); // Admin/Staff who processed the credit
            $table->tinyInteger('status')->default(1); // 1 = Active, 0 = Inactive
            $table->timestamps();

            // Optional foreign keys (uncomment if applicable)
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            // $table->foreign('subjectID')->references('id')->on('subjects')->onDelete('cascade');
            // $table->foreign('processed_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('credited_subjects');
    }
};
