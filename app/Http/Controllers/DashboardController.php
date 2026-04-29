<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $total_units     = Product::sum('stock');
        $low_stock_count = Product::whereIn('status', ['low_stock', 'out_of_stock'])->count();
        $pending_pos     = PurchaseOrder::where('status', 'submitted')->count();

        $lowStockItems = Product::whereIn('status', ['low_stock', 'out_of_stock'])
            ->with('category')
            ->orderBy('stock')
            ->limit($user->isAdmin() ? 8 : 5)
            ->get();

        if ($user->isAdmin()) {
            $total_users    = User::count();
            $recentActivity = StockMovement::with(['product', 'user'])->latest()->take(10)->get();

            return view('dashboard.admin', compact(
                'total_units',
                'low_stock_count',
                'pending_pos',
                'total_users',
                'recentActivity',
                'lowStockItems'
            ));
        }

        $my_open_pos        = PurchaseOrder::where('created_by', $user->id)
            ->whereIn('status', ['draft', 'submitted', 'approved'])
            ->count();
        $pending_deliveries = Delivery::where('received_by', $user->id)
            ->where('status', 'pending')
            ->count();
        $recentActivity     = StockMovement::with(['product', 'user'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();
        $myPos              = PurchaseOrder::where('created_by', $user->id)
            ->with('supplier')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.staff', compact(
            'total_units',
            'low_stock_count',
            'pending_pos',
            'my_open_pos',
            'pending_deliveries',
            'recentActivity',
            'myPos',
            'lowStockItems'
        ));
    }
}
