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
        Schema::table('subjects', function (Blueprint $table) {
            $table->double('credit')->nullable()->default(0)->after('units');
            $table->unsignedBigInteger('prerequisite_id')->nullable()->after('credit');
            $table->foreign('prerequisite_id')->references('id')->on('subjects')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->dropForeign(['prerequisite_id']);
            $table->dropColumn(['credit', 'prerequisite_id']);
        });
    }
};
