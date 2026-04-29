<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $guarded = [];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function inventoryIns() {
        return $this->hasMany(InventoryIn::class);
    }

    public function inventoryOuts() {
        return $this->hasMany(InventoryOut::class);
    }

    public function stockOpnames()
    {
        return $this->hasMany(StockOpname::class);
    }
}
