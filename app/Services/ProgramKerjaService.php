<?php

namespace App\Services;

use App\Models\ProgramKerja;
use Illuminate\Pagination\LengthAwarePaginator;

class ProgramKerjaService
{
    /**
     * Get paginated list of program kerja with optional filters.
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = ProgramKerja::query();

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nama_program', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->latest()->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Find program kerja by ID.
     */
    public function findById(string $id): ProgramKerja
    {
        return ProgramKerja::findOrFail($id);
    }

    /**
     * Create a new program kerja.
     */
    public function create(array $data): ProgramKerja
    {
        return ProgramKerja::create($data);
    }

    /**
     * Update an existing program kerja.
     */
    public function update(string $id, array $data): ProgramKerja
    {
        $programKerja = ProgramKerja::findOrFail($id);
        $programKerja->update($data);

        return $programKerja->fresh();
    }

    /**
     * Soft delete a program kerja.
     */
    public function delete(string $id): bool
    {
        $programKerja = ProgramKerja::findOrFail($id);

        return $programKerja->delete();
    }
}
