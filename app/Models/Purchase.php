<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    //
    protected $fillable = ['supplier_id', 'user_id', 'total_amount', 'date'];
    //`
    public function items()
{
    return $this->hasMany(PurchaseItem::class);
}

    public function supplier()
{
    return $this->belongsTo(Supplier::class);
}
}
