<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Purchase extends Model
{
    protected $table        = 'purchases';
    public    $timestamps   = true;
    protected $guarded      = ['id'];

    public function items() : HasMany
    {
        return $this->hasMany(PurchaseItem::class, 'purchase_id');
    }
}
