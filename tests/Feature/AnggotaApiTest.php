<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnggotaApiTest extends TestCase
{
    use RefreshDatabase;

    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create();
        $this->token = $user->createToken('auth-token')->plainTextToken;
    }

    public function test_index_returns_paginated_anggota(): void
    {
        Anggota::factory(5)->create();

        $response = $this->getJson('/api/anggota');

        $response->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'data' => [['id', 'nama', 'nim', 'jurusan', 'angkatan', 'jabatan', 'status_aktif']],
                    'meta',
                ],
            ]);
    }

    public function test_index_is_public(): void
    {
        $response = $this->getJson('/api/anggota');

        $response->assertOk();
    }

    public function test_show_returns_single_anggota(): void
    {
        $anggota = Anggota::factory()->create();

        $response = $this->getJson("/api/anggota/{$anggota->id}");

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'data' => ['id' => $anggota->id, 'nama' => $anggota->nama],
            ]);
    }

    public function test_store_creates_anggota(): void
    {
        $data = [
            'nama' => 'John Doe',
            'nim' => '1234567890',
            'jurusan' => 'Teknik Informatika',
            'angkatan' => '2024',
            'jabatan' => 'Anggota',
            'status_aktif' => true,
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/anggota', $data);

        $response->assertCreated()
            ->assertJson(['success' => true, 'data' => ['nama' => 'John Doe']]);

        $this->assertDatabaseHas('anggotas', ['nim' => '1234567890']);
    }

    public function test_store_requires_authentication(): void
    {
        $response = $this->postJson('/api/anggota', [
            'nama' => 'John Doe',
            'nim' => '1234567890',
            'jurusan' => 'Teknik Informatika',
            'angkatan' => '2024',
        ]);

        $response->assertUnauthorized();
    }

    public function test_store_validates_required_fields(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/anggota', []);

        $response->assertUnprocessable();
    }

    public function test_store_validates_unique_nim(): void
    {
        Anggota::factory()->create(['nim' => '1234567890']);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/anggota', [
                'nama' => 'Jane Doe',
                'nim' => '1234567890',
                'jurusan' => 'Teknik Informatika',
                'angkatan' => '2024',
            ]);

        $response->assertUnprocessable();
    }

    public function test_update_modifies_anggota(): void
    {
        $anggota = Anggota::factory()->create();

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->putJson("/api/anggota/{$anggota->id}", [
                'nama' => 'Updated Name',
            ]);

        $response->assertOk()
            ->assertJson(['success' => true, 'data' => ['nama' => 'Updated Name']]);
    }

    public function test_destroy_soft_deletes_anggota(): void
    {
        $anggota = Anggota::factory()->create();

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->deleteJson("/api/anggota/{$anggota->id}");

        $response->assertOk()
            ->assertJson(['success' => true]);

        $this->assertSoftDeleted('anggotas', ['id' => $anggota->id]);
    }

    public function test_destroy_requires_authentication(): void
    {
        $anggota = Anggota::factory()->create();

        $response = $this->deleteJson("/api/anggota/{$anggota->id}");

        $response->assertUnauthorized();
    }
}
