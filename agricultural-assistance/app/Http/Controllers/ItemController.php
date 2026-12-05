<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemCategory;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;


class ItemController extends Controller
{

    public function index(Request $request)
    {
        $query = Item::with('category');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('item_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        // Filter inventory items by stock level.
        if ($request->input('stock_level') === 'normal') {
            $query->whereColumn('current_stock', '>', 'reorder_level');

        } elseif ($request->input('stock_level') === 'low') {
            $query->where('current_stock', '>', 0)
                ->whereColumn('current_stock', '<=', 'reorder_level');

        } elseif ($request->input('stock_level') === 'out') {
            $query->where('current_stock', '<=', 0);
        }

        $items = $query
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $categories = ItemCategory::orderBy('name')->get();

        // Inventory stock-level summary counts.
        $normalStockCount = Item::where('current_stock', '>', 0)
            ->whereColumn('current_stock', '>', 'reorder_level')
            ->count();

        $lowStockCount = Item::where('current_stock', '>', 0)
            ->whereColumn('current_stock', '<=', 'reorder_level')
            ->count();

        $outOfStockCount = Item::where('current_stock', '<=', 0)
            ->count();

        return view('items.index', compact(
            'items',
            'categories',
            'normalStockCount',
            'lowStockCount',
            'outOfStockCount'
        ));
    }


    public function create()
    {
        $categories = ItemCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('items.create', compact('categories'));
    }

    public function store(Request $request, ActivityLogger $activityLogger)
    {
        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('item_categories', 'id')
                    ->where('is_active', true),
            ],
            'item_code' => ['required', 'string', 'max:50', 'unique:items,item_code'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'unit' => ['required', 'string', Rule::in(['KG', 'L', 'Packs', 'Bags', 'Other'])],
            'unit_custom' => ['required_if:unit,Other', 'nullable', 'string', 'max:30'],
            'reorder_level' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0',
                'max:9999999999.99',
            ],
        ]);

        // Convert a custom unit into its saved unit name.
        if ($validated['unit'] === 'Other') {
            $validated['unit'] = Str::title(trim($validated['unit_custom']));
        }

        unset($validated['unit_custom']);

        // Stock quantities will be managed through stock transactions.
        $validated['current_stock'] = 0;
        $validated['is_active'] = true;

        $item = Item::create($validated);

        $activityLogger->log(
            'created',
            'Inventory',
            "Created inventory item {$item->name} ({$item->item_code}).",
            $item
        );

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Inventory item created successfully.');
    }

    public function edit(Item $item)
    {
        $categories = ItemCategory::where('is_active', true)
            ->orWhere('id', $item->category_id)
            ->orderBy('name')
            ->get();

        return view('items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item, ActivityLogger $activityLogger)
    {
        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('item_categories', 'id')
                    ->where(function ($query) use ($item) {
                        $query->where('is_active', true)
                            ->orWhere('id', $item->category_id);
                    }),
            ],
            'item_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('items', 'item_code')->ignore($item->id),
            ],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'unit' => ['required', 'string', Rule::in(['KG', 'L', 'Packs', 'Bags', 'Other'])],
            'unit_custom' => ['required_if:unit,Other', 'nullable', 'string', 'max:30'],
            'reorder_level' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0',
                'max:9999999999.99',
            ],
        ]);

        if ($validated['unit'] === 'Other') {
            $validated['unit'] = Str::title(trim($validated['unit_custom']));
        }

        unset($validated['unit_custom']);

        $item->update($validated);

        $activityLogger->log(
            'updated',
            'Inventory',
            "Updated inventory item {$item->name} ({$item->item_code}).",
            $item
        );

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Inventory item updated successfully.');
    }

    public function toggleStatus(Item $item, ActivityLogger $activityLogger)
    {
        $item->update([
            'is_active' => !$item->is_active,
        ]);

        $activityLogger->log(
            $item->is_active ? 'activated' : 'deactivated',
            'Inventory',
            "{$item->name} ({$item->item_code}) was " .
                ($item->is_active ? 'activated' : 'deactivated') . '.',
            $item
        );

        $message = $item->is_active
            ? 'Inventory item activated successfully.'
            : 'Inventory item deactivated successfully.';

        return redirect()
            ->route($this->indexRoute())
            ->with('success', $message);
    }

    private function indexRoute(): string
    {
        return match (auth()->user()->role) {
            'administrator' => 'admin.items.index',
            'chief' => 'chief.items.index',
            default => 'staff.items.index',
        };
    }
}
