<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Stock;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PurchaseController extends Controller
{
    //
    public function create()
    {
        $products = Product::all();
        $suppliers = Supplier::all();

        return view('purchases.create', compact('products', 'suppliers'));
    }

    public function store(Request $request)
    {
        $purchase = Purchase::create([
            'supplier_id' => $request->supplier_id,
            'user_id' => 1,
            'total_amount' => $request->total_amount,
            'date' => now()
        ]);

        foreach ($request->items as $item) {

            PurchaseItem::create([
                'purchase_id' => $purchase->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ]);

            $stock = Stock::firstOrCreate(
                ['product_id' => $item['product_id']],
                ['quantity' => 0]
            );

            $stock->quantity += $item['quantity'];
            $stock->save();
        }

        return redirect()->back()->with('success', 'Purchase saved');
    }
    public function items()
{
    $items = PurchaseItem::with('product', 'purchase')->latest()->get();

    return view('purchases.items', compact('items'));
}
}
