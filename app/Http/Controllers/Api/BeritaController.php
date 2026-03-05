<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBeritaRequest;
use App\Http\Requests\UpdateBeritaRequest;
use App\Http\Resources\BeritaResource;
use App\Services\BeritaService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected BeritaService $beritaService,
    ) {}

    /**
     * Display a paginated list of berita.
     */
    public function index(Request $request): JsonResponse
    {
        $filters = array_merge($request->all(), ['public_only' => true]);
        $data = $this->beritaService->getAll($filters);

        return $this->successResponse(
            BeritaResource::collection($data)->response()->getData(true),
            'Data berita berhasil diambil.'
        );
    }

    /**
     * Display the specified berita by slug.
     */
    public function show(string $slug): JsonResponse
    {
        $berita = $this->beritaService->findBySlug($slug);

        return $this->successResponse(
            new BeritaResource($berita),
            'Detail berita berhasil diambil.'
        );
    }

    /**
     * Store a newly created berita.
     */
    public function store(StoreBeritaRequest $request): JsonResponse
    {
        $berita = $this->beritaService->create($request->validated());

        return $this->successResponse(
            new BeritaResource($berita),
            'Berita berhasil ditambahkan.',
            201
        );
    }

    /**
     * Update the specified berita.
     */
    public function update(UpdateBeritaRequest $request, string $id): JsonResponse
    {
        $berita = $this->beritaService->update($id, $request->validated());

        return $this->successResponse(
            new BeritaResource($berita),
            'Berita berhasil diperbarui.'
        );
    }

    /**
     * Remove the specified berita.
     */
    public function destroy(string $id): JsonResponse
    {
        $this->beritaService->delete($id);

        return $this->successResponse(null, 'Berita berhasil dihapus.');
    }
}
