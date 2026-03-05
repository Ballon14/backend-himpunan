<?php

namespace App\Services;

use App\Models\Galeri;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class GaleriService
{
    /**
     * Get paginated list of galeri with optional filters.
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Galeri::query();

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['kategori'])) {
            $query->where('kategori', $filters['kategori']);
        }

        return $query->latest('tanggal')->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Find galeri by ID.
     */
    public function findById(string $id): Galeri
    {
        return Galeri::findOrFail($id);
    }

    /**
     * Create a new galeri.
     */
    public function create(array $data): Galeri
    {
        if (isset($data['foto']) && $data['foto']) {
            $data['foto'] = $data['foto']->store('galeri/fotos', 'public');
        }

        return Galeri::create($data);
    }

    /**
     * Update an existing galeri.
     */
    public function update(string $id, array $data): Galeri
    {
        $galeri = Galeri::findOrFail($id);

        if (isset($data['foto']) && $data['foto']) {
            if ($galeri->foto) {
                Storage::disk('public')->delete($galeri->foto);
            }
            $data['foto'] = $data['foto']->store('galeri/fotos', 'public');
        }

        $galeri->update($data);

        return $galeri->fresh();
    }

    /**
     * Soft delete a galeri.
     * Note: Files are preserved during soft delete for potential restoration.
     */
    public function delete(string $id): bool
    {
        $galeri = Galeri::findOrFail($id);

        return $galeri->delete();
    }
}
