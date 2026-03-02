<?php

namespace App\Http\Controllers\V1;

use App\DTO\CreateOrderDTO;
use App\DTO\UpdateOrderStatusDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\CreateOrderRequest;
use App\Http\Requests\V1\OrderIndexRequest;
use App\Http\Requests\V1\UpdateOrderStatusRequest;
use App\Http\Resources\V1\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
    )
    {
    }

    public function index(OrderIndexRequest $request): JsonResponse
    {
        $orders = Order::query()
            ->with(['customer', 'items.product'])
            ->when(
                $request->status,
                fn($q) => $q->byStatus($request->integer('status'))
            )
            ->when(
                $request->customer_id,
                fn($q) => $q->byCustomer($request->integer('customer_id'))
            )
            ->inDateRange($request->date_from, $request->date_to)
            ->paginate($request->integer('per_page', 15));

        return $this->paginatedResponse(
            OrderResource::collection($orders)
        );
    }

    public function store(CreateOrderRequest $request): JsonResponse
    {
        $dto   = CreateOrderDTO::fromArray($request->validated());
        $order = $this->orderService->createOrder($dto);

        return $this->createdResponse(
            OrderResource::make($order)
        );
    }

    public function show(Order $order): JsonResponse
    {
        $order->load(['customer', 'items.product']);

        return $this->successResponse(
            OrderResource::make($order)
        );
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): JsonResponse
    {
        $dto   = UpdateOrderStatusDTO::fromArray($request->validated());
        $order = $this->orderService->updateStatus($order, $dto);

        return $this->successResponse(
            OrderResource::make($order)
        );
    }
}
