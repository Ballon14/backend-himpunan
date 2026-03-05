<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGaleriRequest;
use App\Http\Requests\UpdateGaleriRequest;
use App\Http\Resources\GaleriResource;
use App\Services\GaleriService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected GaleriService $galeriService,
    ) {}

    /**
     * Display a paginated list of galeri.
     */
    public function index(Request $request): JsonResponse
    {
        $data = $this->galeriService->getAll($request->all());

        return $this->successResponse(
            GaleriResource::collection($data)->response()->getData(true),
            'Data galeri berhasil diambil.'
        );
    }

    /**
     * Display the specified galeri.
     */
    public function show(string $id): JsonResponse
    {
        $galeri = $this->galeriService->findById($id);

        return $this->successResponse(
            new GaleriResource($galeri),
            'Detail galeri berhasil diambil.'
        );
    }

    /**
     * Store a newly created galeri.
     */
    public function store(StoreGaleriRequest $request): JsonResponse
    {
        $galeri = $this->galeriService->create($request->validated());

        return $this->successResponse(
            new GaleriResource($galeri),
            'Galeri berhasil ditambahkan.',
            201
        );
    }

    /**
     * Update the specified galeri.
     */
    public function update(UpdateGaleriRequest $request, string $id): JsonResponse
    {
        $galeri = $this->galeriService->update($id, $request->validated());

        return $this->successResponse(
            new GaleriResource($galeri),
            'Galeri berhasil diperbarui.'
        );
    }

    /**
     * Remove the specified galeri.
     */
    public function destroy(string $id): JsonResponse
    {
        $this->galeriService->delete($id);

        return $this->successResponse(null, 'Galeri berhasil dihapus.');
    }
}
