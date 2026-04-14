<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderService\AddItemRequest;
use App\Http\Requests\OrderService\ChangeStatusRequest;
use App\Http\Requests\OrderService\StoreOrderServiceRequest;
use App\Http\Requests\OrderService\UpdateOrderServiceRequest;
use App\Models\OrderService;
use App\Services\OrderServiceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderServiceController extends Controller
{
    public function __construct(private readonly OrderServiceService $osService) {}

    // -------------------------------------------------------------------------
    // List / Show
    // -------------------------------------------------------------------------

    public function index(Request $request): JsonResponse
    {
        $query = OrderService::with(['customer', 'vehicle', 'creator'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->customer_id, fn ($q, $id) => $q->where('customer_id', $id))
            ->when($request->date_from, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($request->date_to, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->latest()
            ->paginate(20);

        return response()->json($query);
    }

    public function show(OrderService $orderService): JsonResponse
    {
        $orderService->load([
            'customer',
            'vehicle',
            'creator',
            'items',
            'histories.changedBy',
        ]);

        return response()->json($orderService);
    }

    // -------------------------------------------------------------------------
    // Create / Update
    // -------------------------------------------------------------------------

    public function store(StoreOrderServiceRequest $request): JsonResponse
    {
        $os = $this->osService->create($request->validated(), $request->user());
        return response()->json($os, 201);
    }

    public function update(UpdateOrderServiceRequest $request, OrderService $orderService): JsonResponse
    {
        $os = $this->osService->update($orderService, $request->validated());
        return response()->json($os);
    }

    // -------------------------------------------------------------------------
    // Status
    // -------------------------------------------------------------------------

    public function changeStatus(ChangeStatusRequest $request, OrderService $orderService): JsonResponse
    {
        $os = $this->osService->changeStatus(
            $orderService,
            $request->status,
            $request->user(),
            $request->note,
        );

        return response()->json($os);
    }

    // -------------------------------------------------------------------------
    // Items
    // -------------------------------------------------------------------------

    public function addItem(AddItemRequest $request, OrderService $orderService): JsonResponse
    {
        $item = $this->osService->addItem($orderService, $request->validated());
        return response()->json($item, 201);
    }

    public function removeItem(OrderService $orderService, int $itemId): JsonResponse
    {
        $this->osService->removeItem($orderService, $itemId);
        return response()->json(null, 204);
    }
}
