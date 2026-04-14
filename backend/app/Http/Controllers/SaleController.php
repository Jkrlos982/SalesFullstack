<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Http\Resources\SaleResource;
use App\Models\Sale;
use App\Services\SaleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SaleController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Sale::with('client')->withCount('saleItems');

        if ($request->filled('date_from')) {
            $query->whereDate('sale_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('sale_date', '<=', $request->date_to);
        }
        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        return SaleResource::collection($query->orderByDesc('sale_date')->orderByDesc('id')->paginate(20));
    }

    public function store(StoreSaleRequest $request, SaleService $saleService): \Illuminate\Http\JsonResponse
    {
        $sale = $saleService->create($request->validated());
        return (new SaleResource($sale))->response()->setStatusCode(201);
    }

    public function show(Sale $sale): SaleResource
    {
        return new SaleResource($sale->load('client', 'saleItems.itemable'));
    }

    public function destroy(Sale $sale): JsonResponse
    {
        $sale->delete();
        return response()->json(null, 204);
    }
}
