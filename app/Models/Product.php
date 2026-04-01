<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $table        = 'products';
    public    $timestamps   = true;
    protected $guarded      = ['id'];

    public function items() : HasMany
    {
        return $this->hasMany(PurchaseItem::class, 'product_id');
    }
}
