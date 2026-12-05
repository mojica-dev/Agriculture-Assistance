<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Services\ActivityLogger;

class StockTransactionController extends Controller
{
    public function index()
    {
        $transactions = StockTransaction::with(['item', 'recorder'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10);

        $items = Item::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('stock-transactions.index', compact(
            'transactions',
            'items'
        ));
    }
    public function create()
    {
        $items = Item::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('stock-transactions.create', compact('items'));
    }

    public function store(Request $request, ActivityLogger $activityLogger)
    {
        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'transaction_type' => [
                'required',
                Rule::in(['stock_in', 'stock_out', 'adjustment']),
            ],
            'quantity' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0.01',
                'max:9999999999.99',
            ],
            'source' => ['nullable', 'string', 'max:150'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'remarks' => ['nullable', 'string'],
        ]);

        $stockTransaction = DB::transaction(function () use ($validated) {
            $item = Item::whereKey($validated['item_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (!$item->is_active) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'item_id' => 'This item is inactive and cannot receive stock transactions.',
                ]);
            }

            $stockBefore = (float) $item->current_stock;
            $quantity = (float) $validated['quantity'];

            switch ($validated['transaction_type']) {
                case 'stock_in':
                    $stockAfter = $stockBefore + $quantity;
                    break;

                case 'stock_out':
                    if ($quantity > $stockBefore) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'quantity' => 'The stock-out quantity cannot exceed the available stock.',
                        ]);
                    }

                    $stockAfter = $stockBefore - $quantity;
                    break;

                case 'adjustment':
                    // Quantity represents the newly counted physical stock.
                    $stockAfter = $quantity;
                    $quantity = abs($stockAfter - $stockBefore);
                    break;

                default:
                    return;
            }

            $item->update([
                'current_stock' => $stockAfter,
            ]);

            $stockTransaction = StockTransaction::create([
                'item_id' => $item->id,
                'transaction_type' => $validated['transaction_type'],
                'quantity' => $quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'source' => $validated['source'] ?? null,
                'reference_number' => $validated['reference_number'] ?? null,
                'recorded_by' => auth()->id(),
                'remarks' => $validated['remarks'] ?? null,
            ]);

            return [
                'transaction' => $stockTransaction,
                'item_name' => $item->name,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
            ];
        });

        $activityLogger->log(
            $validated['transaction_type'],
            'Inventory',
            "Recorded {$validated['transaction_type']} for {$stockTransaction['item_name']}. Stock changed from {$stockTransaction['stock_before']} to {$stockTransaction['stock_after']}.",
            $stockTransaction['transaction']
        );

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Stock transaction recorded successfully.');
    }

    private function indexRoute(): string
    {
        return match (auth()->user()->role) {
            'administrator' => 'admin.stock-transactions.index',
            'chief' => 'chief.stock-transactions.index',
            default => 'staff.stock-transactions.index',
        };
    }
}
