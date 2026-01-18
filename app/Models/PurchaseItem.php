<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseItem extends Model
{
    //
    protected $guarded=[];

    public function purchase(){
        return $this->belongsTo(Purchase::class,'purchase_id');
    }

    public function product2(){
        return $this->belongsTo(Product2::class,'product2_id');
    }
}
