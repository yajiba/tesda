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
        // Change the 'value' column from TEXT to LONGTEXT to support large base64 images
        DB::statement('ALTER TABLE app_settings MODIFY COLUMN value LONGTEXT NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert back to TEXT
        DB::statement('ALTER TABLE app_settings MODIFY COLUMN value TEXT NULL');
    }
};
