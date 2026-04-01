<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseItem extends Model
{
    protected $table        = 'purchase_items';
    public    $timestamps   = true;
    protected $guarded      = ['id'];

    public function product() : BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function purchase() : BelongsTo
    {
        return $this->belongsTo(Purchase::class, 'purchase_id');
    }
}
