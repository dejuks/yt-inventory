<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $fillable = ['name', 'unit', 'can_buy', 'can_sell'];

    public function stock()
    {
        return $this->hasOne(Stock::class);
    }
    public function purchaseItems()
{
    return $this->hasMany(PurchaseItem::class);
}

    public function saleItems()
{
    return $this->hasMany(SaleItem::class);
}
public function getStockAttribute()
{
    $purchased = $this->purchaseItems()->sum('quantity');
    $sold = $this->saleItems()->sum('quantity');

    return $purchased - $sold;
}

}
