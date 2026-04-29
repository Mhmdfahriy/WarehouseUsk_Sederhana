<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $guarded = [];

        public function barangs() {
            return $this->hasMany(Barang::class);
        }
    
        public function inventoryIns() {
            return $this->hasMany(InventoryIn::class);
        }
    
        public function inventoryOuts() {
            return $this->hasMany(InventoryOut::class);
        }
}
