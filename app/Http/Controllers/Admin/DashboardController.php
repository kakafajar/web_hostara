<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $activePlansCount = Plan::where('is_active', true)->count();
        $totalPlansCount = Plan::count();
        $customersCount = User::where('role', 'customer')->count();
        $activeCustomersCount = User::where('role', 'customer')->where('is_active', true)->count();
        $newOrdersCount = Lead::where('status', 'new')->count();
        $totalOrdersCount = Lead::count();

        $recentOrders = Lead::query()
            ->with('user')
            ->latest('id')
            ->limit(6)
            ->get();

        return view('admin.dashboard', [
            'activePlansCount' => $activePlansCount,
            'totalPlansCount' => $totalPlansCount,
            'customersCount' => $customersCount,
            'activeCustomersCount' => $activeCustomersCount,
            'newOrdersCount' => $newOrdersCount,
            'totalOrdersCount' => $totalOrdersCount,
            'recentOrders' => $recentOrders,
        ]);
    }
}
