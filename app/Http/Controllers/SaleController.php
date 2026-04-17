<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    //
     public function create()
    {
        $products = Product::all();
        $customers = Customer::all();

        return view('sales.create', compact('products', 'customers'));
    }
    public function store(Request $request)
{
    DB::beginTransaction();

    try {

        $sale = Sale::create([
            'customer_id' => $request->customer_id,
            'user_id' => Auth::id(),
            'total_amount' => $request->total_amount,
            'date' => now()
        ]);

        foreach ($request->items as $item) {

            $product = Product::findOrFail($item['product_id']);

            // 🔴 STOCK CHECK
            if ($product->stock < $item['quantity']) {
                throw new \Exception("Not enough stock for {$product->name}");
            }

            SaleItem::create([
                'sale_id' => $sale->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ]);
        }

        DB::commit();

        return redirect()->route('sale.create')
            ->with('success', 'Sale completed successfully');

    } catch (\Exception $e) {

        DB::rollBack();

        return back()->with('error', $e->getMessage());
    }

}

public function index()
{
    $sales = Sale::with('user')->latest()->get();

    return view('sales.index', compact('sales'));
}
public function show($id)
{
    $sale = Sale::with('items.product')->findOrFail($id);

    return view('sales.show', compact('sale'));
}

}
