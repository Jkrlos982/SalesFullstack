<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleService
{
    public function create(array $data): Sale
    {
        return DB::transaction(function () use ($data) {
            $clientId = $data['client_id'];
            $saleDate = $data['sale_date'] ?? now()->toDateString();

            $this->validateItems($data['items'], $clientId, $saleDate);

            // Rule 2: daily sequence per client
            $sequence = Sale::where('client_id', $clientId)
                ->whereDate('sale_date', $saleDate)
                ->lockForUpdate()
                ->count() + 1;

            $sale = Sale::create([
                'client_id'      => $clientId,
                'daily_sequence' => $sequence,
                'sale_date'      => $saleDate,
                'notes'          => $data['notes'] ?? null,
                'total'          => 0,
            ]);

            $total = 0;

            foreach ($data['items'] as $item) {
                $model = $item['type'] === 'product'
                    ? Product::findOrFail($item['id'])
                    : Service::findOrFail($item['id']);

                $unitPrice = (float) $model->price;
                $qty       = (int) $item['quantity'];
                $subtotal  = $unitPrice * $qty;
                $total    += $subtotal;

                SaleItem::create([
                    'sale_id'       => $sale->id,
                    'itemable_type' => get_class($model),
                    'itemable_id'   => $model->id,
                    'quantity'      => $qty,
                    'unit_price'    => $unitPrice,
                    'subtotal'      => $subtotal,
                ]);

                if ($item['type'] === 'product') {
                    $model->decrement('stock', $qty);
                }
            }

            $sale->update(['total' => $total]);

            return $sale->load('saleItems.itemable', 'client');
        });
    }

    protected function validateItems(array $items, int $clientId, string $saleDate): void
    {
        foreach ($items as $item) {
            if ($item['type'] === 'product') {
                /** @var Product $product */
                $product = Product::find($item['id']);

                if (!$product || !$product->active) {
                    throw ValidationException::withMessages([
                        'items' => ["Product #{$item['id']} is not active or does not exist."],
                    ]);
                }

                if ($product->stock < (int) $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => ["Product '{$product->name}' does not have enough stock (available: {$product->stock})."],
                    ]);
                }

                // Rule 3: max 3 distinct clients per product per day
                $distinctClients = Sale::whereDate('sale_date', $saleDate)
                    ->where('client_id', '!=', $clientId)
                    ->whereHas('saleItems', function ($q) use ($product) {
                        $q->where('itemable_type', Product::class)
                          ->where('itemable_id', $product->id);
                    })
                    ->distinct('client_id')
                    ->count('client_id');

                if ($distinctClients >= 3) {
                    throw ValidationException::withMessages([
                        'items' => ["Product '{$product->name}' has already been sold to 3 different clients today."],
                    ]);
                }

            } elseif ($item['type'] === 'service') {
                /** @var Service $service */
                $service = Service::with('product')->find($item['id']);

                if (!$service || !$service->available) {
                    throw ValidationException::withMessages([
                        'items' => ["Service #{$item['id']} is not available or does not exist."],
                    ]);
                }

                // Rule 4: service may depend on product stock
                if ($service->required_product_id && $service->product) {
                    if ($service->product->stock <= 0) {
                        throw ValidationException::withMessages([
                            'items' => ["Service '{$service->name}' requires product '{$service->product->name}' to have stock, but it is out of stock."],
                        ]);
                    }
                }
            }
        }
    }
}
