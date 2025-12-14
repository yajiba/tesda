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
        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('text'); // text, image, boolean, number
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Insert default settings
        DB::table('app_settings')->insert([
            [
                'key' => 'app_name',
                'value' => 'DOPI Student Information Management System',
                'type' => 'text',
                'description' => 'Application name',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'app_logo',
                'value' => null,
                'type' => 'image',
                'description' => 'Application logo (base64 encoded)',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'app_email',
                'value' => 'admin@tesda.edu.ph',
                'type' => 'text',
                'description' => 'Contact email address',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'app_phone',
                'value' => '(02) 8888-8888',
                'type' => 'text',
                'description' => 'Contact phone number',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'key' => 'app_address',
                'value' => 'TESDA Complex, East Service Road, Taguig City',
                'type' => 'text',
                'description' => 'Office address',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('app_settings');
    }
};
