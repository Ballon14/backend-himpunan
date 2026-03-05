<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAnggotaRequest;
use App\Http\Requests\UpdateAnggotaRequest;
use App\Http\Resources\AnggotaResource;
use App\Services\AnggotaService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected AnggotaService $anggotaService,
    ) {}

    /**
     * Display a paginated list of anggota.
     */
    public function index(Request $request): JsonResponse
    {
        $data = $this->anggotaService->getAll($request->all());

        return $this->successResponse(
            AnggotaResource::collection($data)->response()->getData(true),
            'Data anggota berhasil diambil.'
        );
    }

    /**
     * Display the specified anggota.
     */
    public function show(string $id): JsonResponse
    {
        $anggota = $this->anggotaService->findById($id);

        return $this->successResponse(
            new AnggotaResource($anggota),
            'Detail anggota berhasil diambil.'
        );
    }

    /**
     * Store a newly created anggota.
     */
    public function store(StoreAnggotaRequest $request): JsonResponse
    {
        $anggota = $this->anggotaService->create($request->validated());

        return $this->successResponse(
            new AnggotaResource($anggota),
            'Anggota berhasil ditambahkan.',
            201
        );
    }

    /**
     * Update the specified anggota.
     */
    public function update(UpdateAnggotaRequest $request, string $id): JsonResponse
    {
        $anggota = $this->anggotaService->update($id, $request->validated());

        return $this->successResponse(
            new AnggotaResource($anggota),
            'Anggota berhasil diperbarui.'
        );
    }

    /**
     * Remove the specified anggota.
     */
    public function destroy(string $id): JsonResponse
    {
        $this->anggotaService->delete($id);

        return $this->successResponse(null, 'Anggota berhasil dihapus.');
    }
}
