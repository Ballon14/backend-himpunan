<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProgramKerjaRequest;
use App\Http\Requests\UpdateProgramKerjaRequest;
use App\Http\Resources\ProgramKerjaResource;
use App\Services\ProgramKerjaService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProgramKerjaController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected ProgramKerjaService $programKerjaService,
    ) {}

    /**
     * Display a paginated list of program kerja.
     */
    public function index(Request $request): JsonResponse
    {
        $data = $this->programKerjaService->getAll($request->all());

        return $this->successResponse(
            ProgramKerjaResource::collection($data)->response()->getData(true),
            'Data program kerja berhasil diambil.'
        );
    }

    /**
     * Display the specified program kerja.
     */
    public function show(string $id): JsonResponse
    {
        $programKerja = $this->programKerjaService->findById($id);

        return $this->successResponse(
            new ProgramKerjaResource($programKerja),
            'Detail program kerja berhasil diambil.'
        );
    }

    /**
     * Store a newly created program kerja.
     */
    public function store(StoreProgramKerjaRequest $request): JsonResponse
    {
        $programKerja = $this->programKerjaService->create($request->validated());

        return $this->successResponse(
            new ProgramKerjaResource($programKerja),
            'Program kerja berhasil ditambahkan.',
            201
        );
    }

    /**
     * Update the specified program kerja.
     */
    public function update(UpdateProgramKerjaRequest $request, string $id): JsonResponse
    {
        $programKerja = $this->programKerjaService->update($id, $request->validated());

        return $this->successResponse(
            new ProgramKerjaResource($programKerja),
            'Program kerja berhasil diperbarui.'
        );
    }

    /**
     * Remove the specified program kerja.
     */
    public function destroy(string $id): JsonResponse
    {
        $this->programKerjaService->delete($id);

        return $this->successResponse(null, 'Program kerja berhasil dihapus.');
    }
}
