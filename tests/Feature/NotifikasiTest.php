<?php

namespace Tests\Feature;

use App\Models\NotifikasiModel;
use App\Models\UserModel;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class NotifikasiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Schema::create('user', function (Blueprint $table) {
            $table->string('id_user')->primary();
            $table->string('username')->unique();
            $table->string('password');
            $table->string('remember_token')->nullable();
            $table->timestamps();
        });
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();
            $table->string('jenis');
            $table->string('kategori');
            $table->string('status');
            $table->text('pesan');
            $table->string('updated_by', 40)->nullable();
            $table->unsignedBigInteger('reset_request_id')->nullable();
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('user');
        parent::tearDown();
    }

    public function test_accessor_reads_loaded_user_relation(): void
    {
        $user = UserModel::create([
            'id_user' => 'USR-001',
            'username' => 'petugas_test',
            'password' => bcrypt('password'),
        ]);
        $notifikasi = NotifikasiModel::create([
            'jenis' => 'Data Tiang Ditambahkan',
            'kategori' => 'tiang',
            'status' => 'belum_dibaca',
            'pesan' => 'Test',
            'updated_by' => $user->id_user,
        ]);
        $loaded = NotifikasiModel::with('updatedByUser:id_user,username')->findOrFail($notifikasi->id);

        $this->assertSame('petugas_test', $loaded->updated_by_user);
    }

    public function test_accessor_returns_null_without_related_user(): void
    {
        $notifikasi = NotifikasiModel::create([
            'jenis' => 'Data Tiang Ditambahkan',
            'kategori' => 'tiang',
            'status' => 'belum_dibaca',
            'pesan' => 'Test',
            'updated_by' => null,
        ]);

        $this->assertNull($notifikasi->updated_by_user);
    }
}
