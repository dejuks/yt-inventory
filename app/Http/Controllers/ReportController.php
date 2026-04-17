<?php

namespace App\Http\Controllers;

use App\Models\PurchaseItem;
use App\Models\SaleItem;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    //
    public function stockReport()
    {
        // =========================
        // 1. STOCK IN (PURCHASES)
        // =========================
        $ins = PurchaseItem::with('product')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->created_at,
                    'product' => $item->product->name ?? 'Unknown',
                    'type' => 'IN',
                    'quantity' => $item->quantity
                ];
            });

        // =========================
        // 2. STOCK OUT (SALES)
        // =========================
        $outs = SaleItem::with('product')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->created_at,
                    'product' => $item->product->name ?? 'Unknown',
                    'type' => 'OUT',
                    'quantity' => $item->quantity
                ];
            });

        // =========================
        // 3. MERGE TRANSACTIONS
        // =========================
        $transactions = $ins->merge($outs)
            ->sortBy('date')
            ->values();

        // =========================
        // 4. PRODUCT WISE CHART DATA
        // =========================
        $grouped = $transactions->groupBy('product');

        $labels = $grouped->keys();

        $values = $grouped->map(function ($items) {
            $in = $items->where('type', 'IN')->sum('quantity');
            $out = $items->where('type', 'OUT')->sum('quantity');

            return $in - $out; // current stock per product
        });

        // =========================
        // 5. TOTAL SUMMARY
        // =========================
        $inTotal = PurchaseItem::sum('quantity');
        $outTotal = SaleItem::sum('quantity');

        return view('reports.stock', [
            'transactions' => $transactions,
            'labels' => $labels,
            'values' => $values,
            'inTotal' => $inTotal,
            'outTotal' => $outTotal,
        ]);
    }
}
