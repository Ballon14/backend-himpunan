<?php

namespace Tests\Feature;

use App\Models\ProgramKerja;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramKerjaApiTest extends TestCase
{
    use RefreshDatabase;

    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create();
        $this->token = $user->createToken('auth-token')->plainTextToken;
    }

    public function test_index_returns_paginated_program_kerja(): void
    {
        ProgramKerja::factory(3)->create();

        $response = $this->getJson('/api/program-kerja');

        $response->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonStructure([
                'data' => [
                    'data' => [['id', 'nama_program', 'deskripsi', 'tanggal_mulai', 'tanggal_selesai', 'status']],
                ],
            ]);
    }

    public function test_index_is_public(): void
    {
        $response = $this->getJson('/api/program-kerja');

        $response->assertOk();
    }

    public function test_show_returns_single_program_kerja(): void
    {
        $proker = ProgramKerja::factory()->create();

        $response = $this->getJson("/api/program-kerja/{$proker->id}");

        $response->assertOk()
            ->assertJson(['success' => true, 'data' => ['id' => $proker->id]]);
    }

    public function test_store_creates_program_kerja(): void
    {
        $data = [
            'nama_program' => 'Webinar Teknologi',
            'deskripsi' => 'Deskripsi program kerja baru',
            'tanggal_mulai' => '2026-03-01',
            'tanggal_selesai' => '2026-03-15',
            'status' => 'perencanaan',
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/program-kerja', $data);

        $response->assertCreated()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('program_kerjas', ['nama_program' => 'Webinar Teknologi']);
    }

    public function test_store_requires_authentication(): void
    {
        $response = $this->postJson('/api/program-kerja', [
            'nama_program' => 'Test',
            'deskripsi' => 'Desc',
            'tanggal_mulai' => '2026-03-01',
            'tanggal_selesai' => '2026-03-15',
        ]);

        $response->assertUnauthorized();
    }

    public function test_store_validates_date_order(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/program-kerja', [
                'nama_program' => 'Test',
                'deskripsi' => 'Desc',
                'tanggal_mulai' => '2026-03-15',
                'tanggal_selesai' => '2026-03-01',
            ]);

        $response->assertUnprocessable();
    }

    public function test_update_modifies_program_kerja(): void
    {
        $proker = ProgramKerja::factory()->create();

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->putJson("/api/program-kerja/{$proker->id}", [
                'nama_program' => 'Updated Program',
                'status' => 'berjalan',
            ]);

        $response->assertOk()
            ->assertJson(['success' => true]);
    }

    public function test_destroy_soft_deletes_program_kerja(): void
    {
        $proker = ProgramKerja::factory()->create();

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->deleteJson("/api/program-kerja/{$proker->id}");

        $response->assertOk();
        $this->assertSoftDeleted('program_kerjas', ['id' => $proker->id]);
    }
}
