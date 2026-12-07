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
        Schema::table('tiang', function (Blueprint $table) {
            $table->dropColumn('updated_by');
        });

        Schema::table('ont', function (Blueprint $table) {
            $table->dropColumn('updated_by');
        });

        Schema::table('notifikasi', function (Blueprint $table) {
            $table->dropColumn('updated_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tiang', function (Blueprint $table) {
            $table->string('updated_by')->nullable();
        });

        Schema::table('ont', function (Blueprint $table) {
            $table->string('updated_by')->nullable();
        });

        Schema::table('notifikasi', function (Blueprint $table) {
            $table->string('updated_by')->nullable();
        });
    }
};