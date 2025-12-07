<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        // Get current user
        $user = auth()->user();
        
        // Inventory Statistics
        $stats = [
            'total_items' => Inventory::count(),
            'total_value' => Inventory::sum(DB::raw('price * quantity')),
            'in_stock' => Inventory::where('status', 'in_stock')->count(),
            'low_stock' => Inventory::where('status', 'low_stock')->count(),
            'out_of_stock' => Inventory::where('status', 'out_of_stock')->count(),
            'total_categories' => Inventory::distinct('category')->count('category'),
        ];
        
        // Get recent inventory items (last 5)
        $recentItems = Inventory::latest()->take(5)->get();
        
        // Get low stock items (for alerts)
        $lowStockItems = Inventory::where('status', 'low_stock')
            ->orWhere('status', 'out_of_stock')
            ->orderBy('quantity', 'asc')
            ->take(5)
            ->get();
        
        // Get categories distribution
        $categories = Inventory::select('category', DB::raw('count(*) as count'))
            ->groupBy('category')
            ->orderBy('count', 'desc')
            ->get();
        
        // Get monthly stock value trend (last 6 months)
        $monthlyTrend = $this->getMonthlyTrend();
        
        // Quick stats for cards
        $quickStats = [
            'items_needing_reorder' => Inventory::whereColumn('quantity', '<=', 'reorder_level')
                ->where('quantity', '>', 0)
                ->count(),
            'avg_price' => Inventory::avg('price'),
            'highest_value_item' => Inventory::select('name', DB::raw('price * quantity as total_value'))
                ->orderBy('total_value', 'desc')
                ->first(),
            'new_items_this_month' => Inventory::whereMonth('created_at', now()->month)->count(),
        ];
        
        return view('dashboard', compact(
            'stats', 
            'recentItems', 
            'lowStockItems', 
            'categories',
            'monthlyTrend',
            'quickStats',
            'user'
        ));
    }
    
    /**
     * Get monthly trend data for the last 6 months.
     */
    private function getMonthlyTrend()
    {
        $months = collect();
        
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthName = $date->format('M');
            $year = $date->format('Y');
            
            // Get total value for the month
            $value = Inventory::whereYear('created_at', $year)
                ->whereMonth('created_at', $date->month)
                ->sum(DB::raw('price * quantity'));
            
            $months->push([
                'month' => $monthName,
                'year' => $year,
                'value' => $value ?: 0,
            ]);
        }
        
        return $months;
    }
    
    /**
     * Get recent activity log.
     */
    private function getRecentActivity()
    {
        return [
            [
                'icon' => 'fas fa-box',
                'title' => 'New item added',
                'description' => 'Laptop Dell XPS 13 was added to inventory',
                'time' => '2 hours ago',
                'color' => 'success'
            ],
            [
                'icon' => 'fas fa-edit',
                'title' => 'Item updated',
                'description' => 'Wireless Mouse quantity updated to 45',
                'time' => '5 hours ago',
                'color' => 'info'
            ],
            [
                'icon' => 'fas fa-exclamation-triangle',
                'title' => 'Low stock alert',
                'description' => 'Coffee Beans Arabica is running low (5 left)',
                'time' => '1 day ago',
                'color' => 'warning'
            ],
            [
                'icon' => 'fas fa-chart-line',
                'title' => 'Monthly report',
                'description' => 'Monthly inventory report generated',
                'time' => '2 days ago',
                'color' => 'primary'
            ],
        ];
    }
}