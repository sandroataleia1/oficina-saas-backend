<?php

namespace App\Http\Controllers;

use App\Http\Requests\Service\StoreServiceRequest;
use App\Models\Service;
use App\Services\CatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function __construct(private readonly CatalogService $catalogService) {}

    public function index(Request $request): JsonResponse
    {
        return response()->json($this->catalogService->listServices($request->only('search')));
    }

    public function show(Service $service): JsonResponse
    {
        return response()->json($service);
    }

    public function store(StoreServiceRequest $request): JsonResponse
    {
        $service = $this->catalogService->createService($request->validated());
        return response()->json($service, 201);
    }

    public function update(StoreServiceRequest $request, Service $service): JsonResponse
    {
        $service = $this->catalogService->updateService($service, $request->validated());
        return response()->json($service);
    }

    public function destroy(Service $service): JsonResponse
    {
        $this->catalogService->deleteService($service);
        return response()->json(null, 204);
    }
}
