<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Service extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'description', 'price', 'available', 'required_product_id'];

    protected $casts = [
        'available'           => 'boolean',
        'price'               => 'decimal:2',
        'required_product_id' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'required_product_id');
    }

    public function saleItems(): MorphMany
    {
        return $this->morphMany(SaleItem::class, 'itemable');
    }
}
