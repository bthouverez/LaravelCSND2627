<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('dragons', function (Blueprint $table) {
            $table->unsignedBigInteger('human_id')->nullable();
            $table->foreign('human_id')->references('id')->on('humans');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dragons', function (Blueprint $table) {
            $table->dropColumn('human_id');
        });
    }
};
