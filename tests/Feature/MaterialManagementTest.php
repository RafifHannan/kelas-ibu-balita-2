<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\Materi;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaterialManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_materi(): void
    {
        $admin = User::factory()->create([
            'username' => 'admin_materi_test',
            'role' => 'admin',
            'must_change_password' => false,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.materi.store'), [
            'judul' => 'Panduan MPASI 6-8 Bulan',
            'kategori' => 'Gizi Balita',
            'tipe_konten' => 'teks',
            'deskripsi' => 'Panduan pemberian makanan pendamping ASI.',
            'konten' => 'Berikan bubur saring halus 2-3 kali sehari.',
        ]);

        $response->assertRedirect(route('admin.materi.index'));
        $this->assertDatabaseHas('materi', [
            'judul' => 'Panduan MPASI 6-8 Bulan',
            'kategori' => 'Gizi Balita',
        ]);

        $materi = Materi::first();

        $this->actingAs($admin)->put(route('admin.materi.update', $materi), [
            'judul' => 'Panduan MPASI 6-8 Bulan (Revisi)',
            'kategori' => 'Gizi Balita',
            'tipe_konten' => 'link',
            'link_url' => 'https://kemkes.go.id',
        ])->assertRedirect(route('admin.materi.index'));

        $this->assertDatabaseHas('materi', [
            'id' => $materi->id,
            'judul' => 'Panduan MPASI 6-8 Bulan (Revisi)',
            'tipe_konten' => 'link',
        ]);

        $this->actingAs($admin)->delete(route('admin.materi.destroy', $materi))
            ->assertRedirect(route('admin.materi.index'));

        $this->assertDatabaseMissing('materi', ['id' => $materi->id]);
    }

    public function test_admin_can_distribute_materi_to_kelas_and_kader_can_access_it(): void
    {
        $admin = User::factory()->create([
            'username' => 'admin_distribusi_test',
            'role' => 'admin',
            'must_change_password' => false,
        ]);

        $posyandu = Posyandu::create([
            'nama' => 'Posyandu Melati 1',
            'alamat' => 'Jl. Raya Sumbang',
            'desa' => 'Sumbang',
            'kecamatan' => 'Sumbang',
        ]);

        $kader = User::factory()->create([
            'username' => 'kader_materi_test',
            'role' => 'kader',
            'posyandu_id' => $posyandu->id,
            'must_change_password' => false,
        ]);

        $kelas = Kelas::create([
            'posyandu_id' => $posyandu->id,
            'nama_kelas' => 'Kelas Balita Usia 1-2 Tahun',
            'kelompok_usia' => '1-2 Tahun',
            'usia_min_bulan' => 12,
            'usia_max_bulan' => 24,
            'kapasitas' => 20,
            'is_active' => true,
        ]);

        $materi = Materi::create([
            'judul' => 'Imunisasi Dasar Lengkap',
            'tipe_konten' => 'teks',
            'konten' => 'Jadwal imunisasi wajib balita.',
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)->post(route('admin.distribusi.store'), [
            'materi_id' => $materi->id,
            'kelas_ids' => [$kelas->id],
        ])->assertRedirect(route('admin.distribusi.index'));

        $this->assertDatabaseHas('kelas_materi', [
            'kelas_id' => $kelas->id,
            'materi_id' => $materi->id,
        ]);

        $this->actingAs($kader)->get(route('kader.materi.show', $materi))
            ->assertOk()
            ->assertSee('Imunisasi Dasar Lengkap');
    }
}
