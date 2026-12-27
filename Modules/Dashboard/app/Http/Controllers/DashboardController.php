<?php

namespace Modules\Dashboard\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Modules\Comments\Models\Comment;
use Modules\Orders\Models\Order;
use Modules\Products\Models\Product;
use Modules\Users\Models\User;

class DashboardController extends Controller
{

    public function dashboard()
    {
        $startDate = Carbon::parse('2026-09-10')->startOfDay();
        $today_order =    Order::where(function ($q) use ($startDate) {
            $q->where(function ($sub) use ($startDate) {
                $sub->where('status', 'paid')
                    ->where('created_at', '>=', $startDate);
            })
                ->orWhere(function ($sub) {
                    $sub->where('status', 'reserved')
                        ->where('reserved_until', '<=', now());
                });
        })
            ->whereNull('parent_order_id')->count();

        return response()->json(
            [
                'message' => 'dashboard content',
                'success' => true,
                'data' => [
                    'today_order'   => $today_order,
                    'orders'   => Order::dashboardReport(),
                    'products' => Product::dashboardReport(),
                    'users'    => User::dashboardReport(),
                    'comments' => Comment::dashboardReport(),
                ]
            ]
        );
    }
}
