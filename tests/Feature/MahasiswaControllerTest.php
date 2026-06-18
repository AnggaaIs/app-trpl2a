<?php

use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('creates a mahasiswa', function () {
    $prodi = Prodi::factory()->create();

    $response = $this->post(route('admin.mahasiswa.store'), [
        'nim' => '1234567890',
        'nama' => 'Budi Santoso',
        'tempat_lahir' => 'Bandung',
        'tanggal_lahir' => '2004-01-15',
        'prodi_id' => $prodi->id,
        'ipk' => 3.75,
        'alamat' => 'Jalan Merdeka',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.mahasiswa.index'));

    $this->assertDatabaseHas('mahasiswas', [
        'nim' => '1234567890',
        'nama' => 'Budi Santoso',
        'prodi_id' => $prodi->id,
    ]);
});

it('updates a mahasiswa', function () {
    $prodi = Prodi::factory()->create();
    $mahasiswa = Mahasiswa::factory()->for($prodi)->create();

    $response = $this->put(route('admin.mahasiswa.update', $mahasiswa), [
        'nim' => $mahasiswa->nim,
        'nama' => 'Nama Baru',
        'tempat_lahir' => 'Jakarta',
        'tanggal_lahir' => '2003-05-20',
        'prodi_id' => $prodi->id,
        'ipk' => 3.90,
        'alamat' => 'Alamat Baru',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.mahasiswa.index'));

    expect($mahasiswa->refresh())
        ->nama->toBe('Nama Baru')
        ->alamat->toBe('Alamat Baru')
        ->prodi_id->toBe($prodi->id);
});
