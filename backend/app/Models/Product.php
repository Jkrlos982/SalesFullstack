<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'description', 'price', 'stock', 'active'];

    protected $casts = [
        'active' => 'boolean',
        'price'  => 'decimal:2',
        'stock'  => 'integer',
    ];

    public function saleItems(): MorphMany
    {
        return $this->morphMany(SaleItem::class, 'itemable');
    }

    public function dependentServices(): HasMany
    {
        return $this->hasMany(Service::class, 'required_product_id');
    }
}
