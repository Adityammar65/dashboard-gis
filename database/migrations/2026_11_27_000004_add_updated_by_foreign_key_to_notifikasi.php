<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $hasUpdatedBy = Schema::hasColumn('notifikasi', 'updated_by');

        if (!$hasUpdatedBy) {
            Schema::table('notifikasi', function (Blueprint $table) {
                $table->string('updated_by', 40)->nullable()->after('pesan');
            });
        } else {
            // Map existing usernames to user IDs before adding constraint
            DB::table('notifikasi')
                ->join('user', 'notifikasi.updated_by', '=', 'user.username')
                ->update(['notifikasi.updated_by' => DB::raw('user.id_user')]);

            DB::table('notifikasi')
                ->whereNotNull('updated_by')
                ->whereNotExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('user')
                        ->whereColumn('user.id_user', 'notifikasi.updated_by');
                })
                ->update(['updated_by' => null]);

            Schema::table('notifikasi', function (Blueprint $table) {
                $table->string('updated_by', 40)->nullable()->change();
            });
        }

        Schema::table('notifikasi', function (Blueprint $table) {
            $table->foreign('updated_by')
                ->references('id_user')
                ->on('user')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notifikasi', function (Blueprint $table) {
            $table->dropForeign(['updated_by']);
        });

        DB::table('notifikasi')
            ->join('user', 'notifikasi.updated_by', '=', 'user.id_user')
            ->update(['notifikasi.updated_by' => DB::raw('user.username')]);
    }
};