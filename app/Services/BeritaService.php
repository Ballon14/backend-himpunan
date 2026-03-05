<?php

namespace App\Services;

use App\Models\Berita;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BeritaService
{
    /**
     * Get paginated list of berita with optional filters.
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Berita::query();

        // Public API should only return published berita
        if (!empty($filters['public_only'])) {
            $query->where('status', 'published');
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('isi', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->latest()->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Find published berita by slug.
     */
    public function findBySlug(string $slug): Berita
    {
        return Berita::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();
    }

    /**
     * Find berita by ID.
     */
    public function findById(string $id): Berita
    {
        return Berita::findOrFail($id);
    }

    /**
     * Create a new berita.
     */
    public function create(array $data): Berita
    {
        $data['slug'] = Str::slug($data['judul']) . '-' . Str::random(5);

        if (isset($data['thumbnail']) && $data['thumbnail']) {
            $data['thumbnail'] = $data['thumbnail']->store('berita/thumbnails', 'public');
        }

        return Berita::create($data);
    }

    /**
     * Update an existing berita.
     */
    public function update(string $id, array $data): Berita
    {
        $berita = Berita::findOrFail($id);

        if (isset($data['judul']) && $data['judul'] !== $berita->judul) {
            $data['slug'] = Str::slug($data['judul']) . '-' . Str::random(5);
        }

        if (isset($data['thumbnail']) && $data['thumbnail']) {
            // Delete old thumbnail
            if ($berita->thumbnail) {
                Storage::disk('public')->delete($berita->thumbnail);
            }
            $data['thumbnail'] = $data['thumbnail']->store('berita/thumbnails', 'public');
        }

        $berita->update($data);

        return $berita->fresh();
    }

    /**
     * Soft delete a berita.
     * Note: Files are preserved during soft delete for potential restoration.
     */
    public function delete(string $id): bool
    {
        $berita = Berita::findOrFail($id);

        return $berita->delete();
    }
}
