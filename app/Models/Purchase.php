<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    //
    protected $guarded=[];

    public function purchaseItems(){
        return $this->hasMany(PurchaseItem::class,'purchase_id');
    }

    public function supplier(){
        return $this->belongsTo(Supplier::class,'supplier_id');
    }

    public function warehouse(){
        return $this->belongsTo(Warehouse::class,'warehouse_id');
    }

    public function product2(){
        return $this->belongsTo(Product2::class,'product2_id');
    }
}
