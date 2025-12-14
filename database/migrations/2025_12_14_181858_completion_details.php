<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subject_completions', function (Blueprint $table) {
            $table->id(); // auto-increment primary key

            $table->unsignedBigInteger('advisingEnrolledSubjectsID');
            $table->string('completionType'); // e.g. INC, Removal, etc.
            $table->unsignedBigInteger('adminID');

            $table->date('date');
            $table->time('time');

            $table->string('previousGrade')->nullable();
            $table->string('compliedGrade')->nullable();

            $table->timestamps();

            // Optional foreign keys (uncomment if applicable)
            // $table->foreign('advisingEnrolledSubjectsID')->references('id')->on('advising_enrolled_subjects')->onDelete('cascade');
            // $table->foreign('adminID')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subject_completions');
    }
};
