<?php

namespace Tests\Feature;

use App\Models\Galeri;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GaleriApiTest extends TestCase
{
    use RefreshDatabase;

    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create();
        $this->token = $user->createToken('auth-token')->plainTextToken;
    }

    public function test_index_returns_paginated_galeri(): void
    {
        Galeri::factory(3)->create();

        $response = $this->getJson('/api/galeri');

        $response->assertOk()
            ->assertJson(['success' => true])
            ->assertJsonStructure([
                'data' => [
                    'data' => [['id', 'judul', 'foto', 'kategori', 'tanggal']],
                ],
            ]);
    }

    public function test_index_is_public(): void
    {
        $response = $this->getJson('/api/galeri');

        $response->assertOk();
    }

    public function test_show_returns_single_galeri(): void
    {
        $galeri = Galeri::factory()->create();

        $response = $this->getJson("/api/galeri/{$galeri->id}");

        $response->assertOk()
            ->assertJson(['success' => true, 'data' => ['id' => $galeri->id]]);
    }

    public function test_store_creates_galeri_with_file_upload(): void
    {
        Storage::fake('public');

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/galeri', [
                'judul' => 'Foto Kegiatan',
                'foto' => UploadedFile::fake()->create('foto.jpg', 100, 'image/jpeg'),
                'kategori' => 'Kegiatan',
                'tanggal' => '2026-02-01',
            ]);

        $response->assertCreated()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('galeris', ['judul' => 'Foto Kegiatan']);
    }

    public function test_store_requires_authentication(): void
    {
        $response = $this->postJson('/api/galeri', [
            'judul' => 'Test',
            'kategori' => 'Test',
            'tanggal' => '2026-02-01',
        ]);

        $response->assertUnauthorized();
    }

    public function test_store_validates_required_foto(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/galeri', [
                'judul' => 'Test',
                'kategori' => 'Test',
                'tanggal' => '2026-02-01',
            ]);

        $response->assertUnprocessable();
    }

    public function test_update_modifies_galeri(): void
    {
        $galeri = Galeri::factory()->create();

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->putJson("/api/galeri/{$galeri->id}", [
                'judul' => 'Updated Galeri',
            ]);

        $response->assertOk()
            ->assertJson(['success' => true]);
    }

    public function test_destroy_soft_deletes_galeri(): void
    {
        $galeri = Galeri::factory()->create();

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->deleteJson("/api/galeri/{$galeri->id}");

        $response->assertOk();
        $this->assertSoftDeleted('galeris', ['id' => $galeri->id]);
    }
}
