<?php

namespace Tests\Feature;

use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use App\Models\Poli;
use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ClinicRequirementsTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_redirects_by_role_when_credentials_are_valid(): void
    {
        $admin = $this->createUser('admin', 'admin-login@example.test', [
            'password' => Hash::make('correct-password'),
        ]);

        $this->post(route('login'), [
            'email' => $admin->email,
            'password' => 'correct-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_shows_a_correct_error_for_invalid_credentials(): void
    {
        $this->from(route('login'))
            ->post(route('login'), [
                'email' => 'admin@example.test',
                'password' => 'incorrect-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'Email atau password salah',
            ]);
    }

    public function test_seeded_accounts_can_log_in_with_their_initial_credentials(): void
    {
        $this->seed(UserSeeder::class);

        $accounts = [
            ['email' => 'admin@gmail.com', 'password' => 'admin', 'dashboard' => 'admin.dashboard'],
            ['email' => 'dokter@gmail.com', 'password' => 'dokter', 'dashboard' => 'dokter.dashboard'],
            ['email' => 'pasien@gmail.com', 'password' => 'pasien', 'dashboard' => 'pasien.dashboard'],
        ];

        foreach ($accounts as $account) {
            $this->post(route('login'), [
                'email' => $account['email'],
                'password' => $account['password'],
            ])->assertRedirect(route($account['dashboard']));

            $this->post(route('logout'));
        }
    }

    public function test_admin_can_open_and_submit_the_add_poli_form(): void
    {
        $admin = $this->createUser('admin', 'admin-poli@example.test');

        $this->actingAs($admin)
            ->get(route('polis.create'))
            ->assertOk()
            ->assertSee('Tambah Poli')
            ->assertSee(route('polis.store'));

        $this->post(route('polis.store'), [
            'nama_poli' => 'Poli Anak',
        ])->assertRedirect(route('polis.index'));

        $this->assertDatabaseHas('poli', [
            'nama_poli' => 'Poli Anak',
            'keterangan' => null,
        ]);
    }

    public function test_patient_can_only_view_their_own_registrations_and_examined_details(): void
    {
        $poli = Poli::create(['nama_poli' => 'Poli Umum']);
        $dokter = $this->createUser('dokter', 'dokter@example.test', ['id_poli' => $poli->id]);
        $pasien = $this->createUser('pasien', 'pasien@example.test');
        $pasienLain = $this->createUser('pasien', 'pasien-lain@example.test');
        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
            'status' => 'aktif',
        ]);
        $selesai = DaftarPoli::create([
            'id_pasien' => $pasien->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Demam',
            'no_antrian' => 1,
        ]);
        $menunggu = DaftarPoli::create([
            'id_pasien' => $pasien->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Batuk',
            'no_antrian' => 2,
        ]);
        $milikPasienLain = DaftarPoli::create([
            'id_pasien' => $pasienLain->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Rahasia',
            'no_antrian' => 3,
        ]);
        Periksa::create([
            'id_daftar_poli' => $selesai->id,
            'tgl_periksa' => now(),
            'catatan' => 'Perlu istirahat',
            'biaya_periksa' => 150000,
        ]);

        $this->actingAs($pasien)
            ->get(route('pasien.riwayat.index'))
            ->assertOk()
            ->assertSee('Poli Umum')
            ->assertSee('Selesai diperiksa')
            ->assertSee('Menunggu pemeriksaan')
            ->assertDontSee('Rahasia')
            ->assertSee(route('pasien.riwayat.show', $selesai))
            ->assertDontSee(route('pasien.riwayat.show', $menunggu));

        $this->get(route('pasien.riwayat.show', $selesai))
            ->assertOk()
            ->assertSee('Perlu istirahat')
            ->assertSee('Total biaya');

        $this->get(route('pasien.riwayat.show', $milikPasienLain))
            ->assertNotFound();

        $this->get(route('pasien.riwayat.show', $menunggu))
            ->assertNotFound();
    }

    public function test_profile_password_update_checks_current_password_and_confirmation(): void
    {
        $user = $this->createUser('dokter', 'dokter-profile@example.test', [
            'password' => Hash::make('password-lama'),
        ]);

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Dashboard Dokter')
            ->assertSee('Jadwal Periksa')
            ->assertSee('Riwayat Pasien')
            ->assertSee('Profil & Ganti Password', false);

        $this->put(route('profile.password.update'), [
            'current_password' => 'salah',
            'password' => 'password-baru-123',
            'password_confirmation' => 'password-baru-123',
        ])
            ->assertSessionHasErrors('current_password');

        $this->put(route('profile.password.update'), [
            'current_password' => 'password-lama',
            'password' => 'password-baru-123',
            'password_confirmation' => 'password-baru-123',
        ])->assertRedirect(route('profile.edit'));

        $this->assertTrue(Hash::check('password-baru-123', $user->fresh()->password));
        $this->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Dashboard Dokter')
            ->assertSee('Jadwal Periksa');

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password-baru-123',
        ])->assertRedirect(route('dokter.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_profile_page_keeps_navigation_for_each_user_role(): void
    {
        $menus = [
            'admin' => ['Dashboard Admin', 'Manajemen Poli', 'Manajemen Obat'],
            'dokter' => ['Dashboard Dokter', 'Jadwal Periksa', 'Periksa Pasien'],
            'pasien' => ['Dashboard Pasien', 'Daftar Poli', 'Riwayat Pendaftaran'],
        ];

        foreach ($menus as $role => $labels) {
            $user = $this->createUser($role, "{$role}-profile-menu@example.test");

            $response = $this->actingAs($user)->get(route('profile.edit'))->assertOk();

            foreach ($labels as $label) {
                $response->assertSee($label);
            }
        }
    }

    public function test_admin_can_download_medicine_exports(): void
    {
        $admin = $this->createUser('admin', 'admin@example.test');
        Obat::create([
            'nama_obat' => 'Paracetamol',
            'kemasan' => 'Tablet',
            'stok' => 12,
            'harga' => 5000,
        ]);

        $this->actingAs($admin)
            ->get(route('dokter.index'))
            ->assertOk()
            ->assertSee(route('admin.export.dokter.excel'));

        $this->get(route('pasien.index'))
            ->assertOk()
            ->assertSee(route('admin.export.pasien.pdf'));

        $this->get(route('obat.index'))
            ->assertOk()
            ->assertSee('Stok')
            ->assertSee(route('admin.export.obat.excel'));

        $this->get(route('profile.edit'))->assertOk();

        foreach (['dokter', 'pasien', 'obat'] as $type) {
            $this->get(route("admin.export.{$type}.excel"))
                ->assertOk()
                ->assertDownload("data-{$type}.xlsx");

            $this->get(route("admin.export.{$type}.pdf"))
                ->assertOk()
                ->assertDownload("data-{$type}.pdf");
        }
    }

    private function createUser(string $role, string $email, array $attributes = []): User
    {
        return User::create(array_merge([
            'nama' => ucfirst($role),
            'email' => $email,
            'password' => Hash::make('password-lama'),
            'role' => $role,
            'alamat' => 'Alamat',
            'no_ktp' => $email,
            'no_hp' => '08123456789',
        ], $attributes));
    }
}
