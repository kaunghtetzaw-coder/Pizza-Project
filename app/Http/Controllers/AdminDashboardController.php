<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{

    public function adminDashboard()
    {
        $totalOrders = Order::count();

        $completedOrders = Order::where('status', 'success');

        $totalRevenue = (clone $completedOrders)->sum('total_price');

        $totalCustomers = Order::whereNotNull('user_id')
            ->distinct('user_id')
            ->count('user_id');

        $pizzasSold = OrderItem::whereIn('order_id', Order::where('status', 'success')->select('id'))->sum('quantity');

        $recentOrders = Order::with(['user', 'items'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'totalRevenue',
            'totalCustomers',
            'pizzasSold',
            'recentOrders'
        ));
    }

    public function salesReport(Request $request)
    {

        $allowedPeriods = ['today', 'week', 'month', 'year', 'custom'];

        $period = $request->input('period', 'month');

        if (! in_array($period, $allowedPeriods)) {
            $period = 'month';
        }

        if ($period == 'custom') {
            $request->validate([
                'start_date' => 'required|date',
                'end_date'   => 'required|date|after_or_equal:start_date',
            ]);
        }

        switch ($period) {

            case 'today':
                $startDate = Carbon::today()->startOfDay();
                $endDate   = Carbon::today()->endOfDay();
                $groupMode = 'hour';
                break;

            case 'week':
                $startDate = Carbon::now()->startOfWeek();
                $endDate   = Carbon::now()->endOfWeek();
                $groupMode = 'day';
                break;

            case 'year':
                $startDate = Carbon::now()->startOfYear();
                $endDate   = Carbon::now()->endOfYear();
                $groupMode = 'month';
                break;

            case 'custom':
                $startDate = Carbon::parse($request->start_date)->startOfDay();
                $endDate   = Carbon::parse($request->end_date)->endOfDay();

                $days = $startDate->diffInDays($endDate) + 1;

                if ($days == 1) {
                    $groupMode = 'hour';
                } elseif ($days <= 31) {
                    $groupMode = 'day';
                } else {
                    $groupMode = 'month';
                }
                break;

            default:
                $startDate = Carbon::now()->startOfMonth();
                $endDate   = Carbon::now()->endOfMonth();
                $groupMode = 'day';
                break;
        }

        $orders = Order::where('status', 'success')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select('id', 'order_code', 'total_price', 'created_at')
            ->orderBy('created_at', 'asc')
            ->get();

        $totalSales = $orders->sum('total_price');

        $totalOrders = $orders->count();

        $averageOrderValue = $totalOrders > 0
            ? $totalSales / $totalOrders
            : 0;

        $groupedSales = $orders->groupBy(function ($order) use ($groupMode) {

            $date = Carbon::parse($order->created_at);

            if ($groupMode == 'hour') {
                return $date->format('H:00');
            }

            if ($groupMode == 'month') {
                return $date->format('Y-m');
            }

            return $date->format('Y-m-d');
        });

        $reportRows = $groupedSales->map(function ($group, $key) use ($groupMode) {

            if ($groupMode == 'hour') {
                $label = $key;
            } elseif ($groupMode == 'month') {
                $label = Carbon::createFromFormat('Y-m', $key)->format('M Y');
            } else {
                $label = Carbon::parse($key)->format('d M Y');
            }

            return [
                'label'  => $label,
                'orders' => $group->count(),
                'sales'  => $group->sum('total_price'),
            ];

        })->values();

        $dailySales = $orders->groupBy(function ($order) {
            return Carbon::parse($order->created_at)->format('Y-m-d');
        });

        $bestSalesDay = $dailySales->map(function ($group, $date) {

            return [
                'label' => Carbon::parse($date)->format('d M Y'),
                'sales' => $group->sum('total_price'),
            ];

        })->sortByDesc('sales')->first();

        $chartLabels = $reportRows->pluck('label');
        $chartSales  = $reportRows->pluck('sales');

        return view('admin.report.sales', compact(
            'period',
            'startDate',
            'endDate',
            'totalSales',
            'totalOrders',
            'averageOrderValue',
            'bestSalesDay',
            'reportRows',
            'chartLabels',
            'chartSales'
        ));
    }

}
