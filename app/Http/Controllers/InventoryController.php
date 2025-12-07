<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Start query
        $query = Inventory::query();
        
        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('sku', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }
        
        // Category filter
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }
        
        // Status filter
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        // Get unique categories for dropdown
        $categories = Inventory::distinct('category')->pluck('category');
        
        // Get paginated results
        $inventory = $query->latest()->paginate(15);
        
        // Append query parameters to pagination links
        if ($request->has('search')) {
            $inventory->appends(['search' => $request->search]);
        }
        if ($request->has('category')) {
            $inventory->appends(['category' => $request->category]);
        }
        if ($request->has('status')) {
            $inventory->appends(['status' => $request->status]);
        }
        
        // Get stats for dashboard (filtered stats)
        $stats = [
            'total_items' => $query->count(),
            'total_value' => $inventory->sum(function($item) {
                return $item->price * $item->quantity;
            }),
            'in_stock' => $query->clone()->where('status', 'in_stock')->count(),
            'low_stock' => $query->clone()->where('status', 'low_stock')->count(),
            'out_of_stock' => $query->clone()->where('status', 'out_of_stock')->count(),
            'total_categories' => $categories->count(),
        ];
        
        return view('inventory.index', compact('inventory', 'stats', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('inventory.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:inventories,sku|max:50',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'category' => 'required|string|max:100',
            'cost' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:100',
            'reorder_level' => 'required|integer|min:0',
        ]);

        $inventory = Inventory::create($request->all());
        $inventory->updateStatus();

        return redirect()->route('inventory.index')
            ->with('success', 'Inventory item created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Inventory $inventory)
    {
        return view('inventory.show', compact('inventory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Inventory $inventory)
    {
        return view('inventory.edit', compact('inventory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Inventory $inventory)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:inventories,sku,' . $inventory->id . '|max:50',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'category' => 'required|string|max:100',
            'cost' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:100',
            'reorder_level' => 'required|integer|min:0',
        ]);

        $inventory->update($request->all());
        $inventory->updateStatus();

        return redirect()->route('inventory.index')
            ->with('success', 'Inventory item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Inventory $inventory)
    {
        $inventory->delete();

        return redirect()->route('inventory.index')
            ->with('success', 'Inventory item deleted successfully.');
    }

    /**
     * Restore soft deleted item.
     */
    public function restore($id)
    {
        $inventory = Inventory::withTrashed()->findOrFail($id);
        $inventory->restore();

        return redirect()->route('inventory.index')
            ->with('success', 'Inventory item restored successfully.');
    }

    /**
     * Permanent delete.
     */
    public function forceDelete($id)
    {
        $inventory = Inventory::withTrashed()->findOrFail($id);
        $inventory->forceDelete();

        return redirect()->route('inventory.index')
            ->with('success', 'Inventory item permanently deleted.');
    }
}