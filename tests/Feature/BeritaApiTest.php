<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BeritaApiTest extends TestCase
{
    use RefreshDatabase;

    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->create();
        $this->token = $user->createToken('auth-token')->plainTextToken;
    }

    public function test_index_only_returns_published_berita(): void
    {
        Berita::factory()->create(['status' => 'published']);
        Berita::factory()->create(['status' => 'draft']);

        $response = $this->getJson('/api/berita');

        $response->assertOk()
            ->assertJson(['success' => true]);

        $data = $response->json('data.data');
        $this->assertCount(1, $data);
        $this->assertEquals('published', $data[0]['status']);
    }

    public function test_show_by_slug(): void
    {
        $berita = Berita::factory()->create(['status' => 'published']);

        $response = $this->getJson("/api/berita/{$berita->slug}");

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'data' => ['slug' => $berita->slug],
            ]);
    }

    public function test_store_creates_berita(): void
    {
        $data = [
            'judul' => 'Berita Test Terbaru',
            'isi' => '<p>Isi berita lengkap</p>',
            'status' => 'draft',
        ];

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/berita', $data);

        $response->assertCreated()
            ->assertJson(['success' => true])
            ->assertJsonPath('data.judul', 'Berita Test Terbaru');

        $this->assertDatabaseHas('beritas', ['judul' => 'Berita Test Terbaru']);
    }

    public function test_store_auto_generates_slug(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/berita', [
                'judul' => 'Judul Berita Baru',
                'isi' => '<p>Konten</p>',
            ]);

        $response->assertCreated();
        $this->assertNotNull($response->json('data.slug'));
        $this->assertStringContains('judul-berita-baru', $response->json('data.slug'));
    }

    public function test_store_requires_authentication(): void
    {
        $response = $this->postJson('/api/berita', [
            'judul' => 'Test',
            'isi' => 'Isi',
        ]);

        $response->assertUnauthorized();
    }

    public function test_update_modifies_berita(): void
    {
        $berita = Berita::factory()->create();

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->putJson("/api/berita/{$berita->id}", [
                'judul' => 'Judul Diperbarui',
                'status' => 'published',
            ]);

        $response->assertOk()
            ->assertJson(['success' => true]);
    }

    public function test_destroy_soft_deletes_berita(): void
    {
        $berita = Berita::factory()->create();

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->deleteJson("/api/berita/{$berita->id}");

        $response->assertOk();
        $this->assertSoftDeleted('beritas', ['id' => $berita->id]);
    }

    /**
     * Custom assertion: check that a string contains a substring.
     */
    private function assertStringContains(string $needle, string $haystack): void
    {
        $this->assertTrue(
            str_contains($haystack, $needle),
            "Failed asserting that '{$haystack}' contains '{$needle}'."
        );
    }
}
