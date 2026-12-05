<?php

namespace App\Http\Controllers;

use App\Models\ItemCategory;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ItemCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = ItemCategory::withCount('items');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $categories = $query
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // Overall category statistics (independent of search filters).
        $totalCategories = ItemCategory::count();

        $totalAssignedItems = ItemCategory::has('items')
            ->withCount('items')
            ->get()
            ->sum('items_count');

        $emptyCategories = ItemCategory::doesntHave('items')->count();

        return view('categories.index', compact(
            'categories',
            'totalCategories',
            'totalAssignedItems',
            'emptyCategories'
        ));
    }


    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request, ActivityLogger $activityLogger)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:item_categories,name'],
            'description' => ['nullable', 'string'],
        ]);

        $category = ItemCategory::create($validated);

        $activityLogger->log(
            'created',
            'Inventory Categories',
            "Created inventory category '{$category->name}'.",
            $category
        );

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Item category created successfully.');
    }

    public function edit(ItemCategory $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, ItemCategory $category, ActivityLogger $activityLogger)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('item_categories', 'name')->ignore($category->id),
            ],
            'description' => ['nullable', 'string'],
        ]);

        $category->update($validated);

        $activityLogger->log(
            'updated',
            'Inventory Categories',
            "Updated inventory category '{$category->name}'.",
            $category
        );

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Item category updated successfully.');
    }

    public function toggleStatus(
        ItemCategory $category,
        ActivityLogger $activityLogger
    ) {
        $oldStatus = $category->is_active;

        $category->is_active = ! $oldStatus;
        $category->save();

        $activityLogger->log(
            'updated',
            'Inventory Categories',
            "Changed inventory category '{$category->name}' status from "
                . ($oldStatus ? 'active' : 'inactive')
                . ' to '
                . ($category->is_active ? 'active' : 'inactive')
                . '.',
            $category
        );

        $message = $category->is_active
            ? 'Item category reactivated successfully.'
            : 'Item category deactivated successfully. It will no longer be available for new inventory items.';

        return redirect()
            ->route($this->indexRoute())
            ->with('success', $message);
    }


    public function destroy(ItemCategory $category, ActivityLogger $activityLogger)
    {
        if ($category->items()->exists()) {
            return redirect()
                ->route($this->indexRoute())
                ->with('error', 'This category cannot be deleted because it has items assigned to it.');
        }

        $categoryName = $category->name;

        $category->delete();

        $activityLogger->log(
            'deleted',
            'Inventory Categories',
            "Deleted inventory category '{$categoryName}'.",
            $category
        );

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Item category deleted successfully.');
    }

    private function indexRoute(): string
    {
        return match (auth()->user()->role) {
            'administrator' => 'admin.categories.index',
            'chief' => 'chief.categories.index',
            default => 'staff.categories.index',
        };
    }
}
