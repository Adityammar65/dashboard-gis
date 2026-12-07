<?php

namespace Tests\Feature;

use App\Http\Middleware\CekLogin;
use App\Models\ONTModel;
use App\Models\TiangModel;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class HalamanBerandaTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Cache::put('settings', ['kode_wilayah' => '']);

        Schema::create('wilayah', function (Blueprint $table) {
            $table->string('kode_wilayah')->primary();
            $table->string('nama_wilayah');
        });

        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();
            $table->string('jenis');
            $table->string('kategori');
            $table->string('status');
            $table->text('pesan');
            $table->timestamps();
        });

        Schema::create('tiang', function (Blueprint $table) {
            $table->string('kode_tiang')->primary();
            $table->string('wilayah');
            $table->string('kecamatan');
            $table->string('kelurahan');
            $table->string('status');
            $table->string('nama_petugas');
            $table->timestamps();
        });

        Schema::create('ont', function (Blueprint $table) {
            $table->string('kode_ont')->primary();
            $table->string('wilayah');
            $table->string('kecamatan');
            $table->string('kelurahan');
            $table->string('status');
            $table->string('nama_petugas');
            $table->timestamps();
        });

        TiangModel::query()->insert([
            'kode_tiang' => 'T-001',
            'wilayah' => 'Wilayah A',
            'kecamatan' => 'Kecamatan A',
            'kelurahan' => 'Kelurahan A',
            'status' => 'aktif',
            'nama_petugas' => 'Petugas A',
        ]);

        ONTModel::query()->insert([
            'kode_ont' => 'O-001',
            'wilayah' => 'Wilayah A',
            'kecamatan' => 'Kecamatan A',
            'kelurahan' => 'Kelurahan A',
            'status' => 'aktif',
            'nama_petugas' => 'Petugas A',
        ]);

        $this->withoutMiddleware(CekLogin::class);
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('ont');
        Schema::dropIfExists('tiang');
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('wilayah');
        Cache::forget('settings');

        parent::tearDown();
    }

    public function test_home_page_returns_recent_assets_without_removed_updated_by_columns(): void
    {
        $this->get('/home')
            ->assertOk()
            ->assertInertia(fn(Assert $page) => $page
                ->component('Home', false)
                ->has('recentAssets', 2)
                ->where('recentAssets.0.nama_petugas', 'Petugas A')
                ->where('recentAssets.1.nama_petugas', 'Petugas A')
                ->missing('recentAssets.0.updated_by')
                ->missing('recentAssets.1.updated_by'));
    }
}
