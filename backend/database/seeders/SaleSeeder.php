<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        $clients  = Client::all();
        $products = Product::where('active', true)->where('stock', '>', 0)->get();
        $services = Service::where('available', true)->get()->filter(function ($s) {
            if ($s->required_product_id) {
                return $s->product && $s->product->stock > 0;
            }
            return true;
        })->values();

        if ($clients->isEmpty() || ($products->isEmpty() && $services->isEmpty())) {
            return;
        }

        $salesPerDay = []; // ['clientId-date' => count]

        for ($i = 0; $i < 50; $i++) {
            $daysAgo  = rand(0, 59);
            $saleDate = now()->subDays($daysAgo)->toDateString();
            $client   = $clients->random();
            $key      = "{$client->id}-{$saleDate}";

            $salesPerDay[$key] = ($salesPerDay[$key] ?? 0) + 1;
            $sequence = $salesPerDay[$key];

            DB::transaction(function () use ($client, $saleDate, $sequence, $products, $services) {
                $sale = Sale::create([
                    'client_id'      => $client->id,
                    'daily_sequence' => $sequence,
                    'sale_date'      => $saleDate,
                    'total'          => 0,
                    'notes'          => null,
                ]);

                $itemCount = rand(1, 4);
                $total     = 0;
                $usedItems = [];

                for ($j = 0; $j < $itemCount; $j++) {
                    $useProduct = $products->isNotEmpty() && (rand(0, 1) || $services->isEmpty());

                    if ($useProduct) {
                        $product = $products->random();
                        if (in_array("product-{$product->id}", $usedItems)) continue;
                        $usedItems[] = "product-{$product->id}";

                        $qty      = rand(1, min(3, $product->stock));
                        $price    = (float) $product->price;
                        $subtotal = $price * $qty;
                        $total   += $subtotal;

                        SaleItem::create([
                            'sale_id'       => $sale->id,
                            'itemable_type' => Product::class,
                            'itemable_id'   => $product->id,
                            'quantity'      => $qty,
                            'unit_price'    => $price,
                            'subtotal'      => $subtotal,
                        ]);
                    } elseif ($services->isNotEmpty()) {
                        $service = $services->random();
                        if (in_array("service-{$service->id}", $usedItems)) continue;
                        $usedItems[] = "service-{$service->id}";

                        $qty      = 1;
                        $price    = (float) $service->price;
                        $subtotal = $price;
                        $total   += $subtotal;

                        SaleItem::create([
                            'sale_id'       => $sale->id,
                            'itemable_type' => Service::class,
                            'itemable_id'   => $service->id,
                            'quantity'      => $qty,
                            'unit_price'    => $price,
                            'subtotal'      => $subtotal,
                        ]);
                    }
                }

                $sale->update(['total' => $total]);
            });
        }
    }
}
