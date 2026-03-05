<?php

namespace App\Services;

use App\Models\Anggota;
use Illuminate\Pagination\LengthAwarePaginator;

class AnggotaService
{
    /**
     * Get paginated list of anggota with optional search.
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Anggota::query();

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%")
                  ->orWhere('jurusan', 'like', "%{$search}%");
            });
        }

        if (isset($filters['status_aktif'])) {
            $query->where('status_aktif', $filters['status_aktif']);
        }

        if (!empty($filters['angkatan'])) {
            $query->where('angkatan', $filters['angkatan']);
        }

        return $query->latest()->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Find anggota by ID.
     */
    public function findById(string $id): Anggota
    {
        return Anggota::findOrFail($id);
    }

    /**
     * Create a new anggota.
     */
    public function create(array $data): Anggota
    {
        return Anggota::create($data);
    }

    /**
     * Update an existing anggota.
     */
    public function update(string $id, array $data): Anggota
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->update($data);

        return $anggota->fresh();
    }

    /**
     * Soft delete an anggota.
     */
    public function delete(string $id): bool
    {
        $anggota = Anggota::findOrFail($id);

        return $anggota->delete();
    }
}
