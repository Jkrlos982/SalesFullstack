<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function summary(): JsonResponse
    {
        $currentMonth = now()->format('Y-m');
        $lastMonth    = now()->subMonth()->format('Y-m');

        $current = Sale::whereRaw("DATE_FORMAT(sale_date, '%Y-%m') = ?", [$currentMonth])
            ->selectRaw('COUNT(*) as count, COALESCE(SUM(total), 0) as total')
            ->first();

        $last = Sale::whereRaw("DATE_FORMAT(sale_date, '%Y-%m') = ?", [$lastMonth])
            ->selectRaw('COUNT(*) as count, COALESCE(SUM(total), 0) as total')
            ->first();

        return response()->json([
            'current_month_total' => $current->total ?? 0,
            'current_month_count' => $current->count ?? 0,
            'last_month_total'    => $last->total ?? 0,
            'last_month_count'    => $last->count ?? 0,
        ]);
    }

    public function salesByDay(Request $request): JsonResponse
    {
        $from = $request->get('date_from', now()->subDays(29)->toDateString());
        $to   = $request->get('date_to', now()->toDateString());

        $rows = Sale::selectRaw('sale_date, COALESCE(SUM(total), 0) as total')
            ->whereDate('sale_date', '>=', $from)
            ->whereDate('sale_date', '<=', $to)
            ->groupBy('sale_date')
            ->orderBy('sale_date')
            ->get()
            ->map(fn($r) => ['date' => $r->sale_date->toDateString(), 'total' => (float) $r->total]);

        return response()->json($rows);
    }

    public function topClients(Request $request): JsonResponse
    {
        $limit = (int) $request->get('limit', 5);

        $rows = Sale::join('clients', 'clients.id', '=', 'sales.client_id')
            ->selectRaw('clients.name as client_name, COALESCE(SUM(sales.total), 0) as total')
            ->whereNull('sales.deleted_at')
            ->groupBy('clients.id', 'clients.name')
            ->orderByDesc('total')
            ->limit($limit)
            ->get();

        return response()->json($rows);
    }

    public function topProducts(Request $request): JsonResponse
    {
        $limit = (int) $request->get('limit', 5);

        $products = SaleItem::where('itemable_type', Product::class)
            ->join('products', 'products.id', '=', 'sale_items.itemable_id')
            ->selectRaw('products.name as name, "Product" as type, SUM(sale_items.quantity) as quantity')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('quantity')
            ->limit($limit)
            ->get();

        $services = SaleItem::where('itemable_type', Service::class)
            ->join('services', 'services.id', '=', 'sale_items.itemable_id')
            ->selectRaw('services.name as name, "Service" as type, SUM(sale_items.quantity) as quantity')
            ->groupBy('services.id', 'services.name')
            ->orderByDesc('quantity')
            ->limit($limit)
            ->get();

        $merged = $products->concat($services)
            ->sortByDesc('quantity')
            ->take($limit)
            ->values();

        return response()->json($merged);
    }
}
