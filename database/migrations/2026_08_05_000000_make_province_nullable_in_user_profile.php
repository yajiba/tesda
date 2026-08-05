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
        if (Schema::hasTable('user_profile')) {
            if (Schema::hasColumn('user_profile', 'birth_province') && Schema::hasColumn('user_profile', 'province') && Schema::hasColumn('user_profile', 'add_province')) {
                DB::statement("ALTER TABLE `user_profile` MODIFY `birth_province` VARCHAR(255) NULL, MODIFY `province` VARCHAR(255) NULL, MODIFY `add_province` VARCHAR(255) NULL");
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('user_profile')) {
            if (Schema::hasColumn('user_profile', 'birth_province') && Schema::hasColumn('user_profile', 'province') && Schema::hasColumn('user_profile', 'add_province')) {
                DB::statement("ALTER TABLE `user_profile` MODIFY `birth_province` VARCHAR(255) NOT NULL, MODIFY `province` VARCHAR(255) NOT NULL, MODIFY `add_province` VARCHAR(255) NOT NULL");
            }
        }
    }
};
