<?php

namespace Tests\Feature;

use App\Http\Middleware\CekLogin;
use App\Models\ONTModel;
use App\Models\TiangModel;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TiangOntSimpanUpdateTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Schema::create('wilayah', function (Blueprint $table) {
            $table->string('kode_wilayah')->primary();
            $table->string('nama_wilayah');
        });
        foreach (['tiang', 'ont'] as $tableName) {
            Schema::create($tableName, function (Blueprint $table) use ($tableName) {
                $table->string($tableName === 'tiang' ? 'kode_tiang' : 'kode_ont')->primary();
                $table->string('wilayah');
                $table->string('kecamatan');
                $table->string('kelurahan');
                $table->string('status');
                $table->string('kode_wilayah')->nullable();
                $table->string($tableName === 'tiang' ? 'deskripsi_tiang' : 'deskripsi_ont')->nullable();
                foreach (range(1, 5) as $number) {
                    $table->string(($tableName === 'tiang' ? 'foto_tiang_' : 'foto_ont_') . $number)->nullable();
                }
                $table->string('latitude')->nullable();
                $table->string('longitude')->nullable();
                $table->string('nama_petugas');
                $table->timestamps();
            });
        }
        $this->withoutMiddleware(CekLogin::class);
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('ont');
        Schema::dropIfExists('tiang');
        Schema::dropIfExists('wilayah');
        parent::tearDown();
    }

    public function test_tiang_insert_and_update_match_schema_without_updated_by(): void
    {
        $this->post('/simpan-tiang', $this->data('tiang', 'T-001'))
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('tiang', ['kode_tiang' => 'T-001']);

        $this->post('/update-tiang/T-001', $this->data('tiang', 'T-001', 'Petugas Baru'))
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('tiang', ['kode_tiang' => 'T-001', 'nama_petugas' => 'Petugas Baru']);
    }

    public function test_ont_insert_and_update_match_schema_without_updated_by(): void
    {
        $this->post('/simpan-ont', $this->data('ont', 'O-001'))
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('ont', ['kode_ont' => 'O-001']);

        $this->post('/update-ont/O-001', $this->data('ont', 'O-001', 'Petugas Baru'))
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('ont', ['kode_ont' => 'O-001', 'nama_petugas' => 'Petugas Baru']);
    }

    private function data(string $type, string $code, string $officer = 'Petugas Test'): array
    {
        $prefix = $type === 'tiang' ? 'tiang' : 'ont';
        $data = [
            'wilayah' => 'Wilayah A',
            'kecamatan' => 'Kecamatan A',
            'kelurahan' => 'Kelurahan A',
            "deskripsi_{$prefix}" => 'Deskripsi test',
            'latitude' => '1.2345',
            'longitude' => '6.7890',
            'nama_petugas' => $officer,
            'status' => 'aktif',
        ];
        $data[$type === 'tiang' ? 'kode_tiang' : 'kode_ont'] = $code;

        $photoPrefix = $type === 'tiang' ? 'foto_tiang_' : 'foto_ont_';
        foreach (range(1, 3) as $number) {
            $data[$photoPrefix . $number] = UploadedFile::fake()->image("foto{$number}.jpg");
        }

        return $data;
    }
}
