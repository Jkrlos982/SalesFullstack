<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SaleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'client'         => new ClientResource($this->whenLoaded('client')),
            'daily_sequence' => $this->daily_sequence,
            'sale_date'      => $this->sale_date->toDateString(),
            'total'          => $this->total,
            'notes'          => $this->notes,
            'items'          => SaleItemResource::collection($this->whenLoaded('saleItems')),
            'items_count'    => $this->whenCounted('saleItems'),
            'created_at'     => $this->created_at,
        ];
    }
}
