<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $revenue = (int) Order::where('payment_status', 'paid')->where('status', '!=', 'cancelled')->sum('total');
        $monthRevenue = (int) Order::where('payment_status', 'paid')
            ->where('status', '!=', 'cancelled')
            ->where('created_at', '>=', now()->startOfMonth())
            ->sum('total');

        // Jumlah pesanan per status
        $statusCounts = Order::select('status', DB::raw('count(*) as total'))->groupBy('status')->pluck('total', 'status');

        // Pesanan 6 bulan terakhir (dihitung di PHP agar kompatibel dengan SQLite/MySQL/PostgreSQL)
        $months = collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));
        $orders6 = Order::where('created_at', '>=', $months->first())->where('status', '!=', 'cancelled')->get(['created_at', 'total']);

        $chart = $months->map(function ($month) use ($orders6) {
            $in = $orders6->filter(fn ($o) => $o->created_at->isSameMonth($month));

            return [
                'label' => $month->translatedFormat('M'),
                'count' => $in->count(),
                'total' => (int) $in->sum('total'),
            ];
        });

        return view('admin.dashboard', [
            'stats' => [
                'orders' => Order::count(),
                'pending' => $statusCounts['pending'] ?? 0,
                'production' => ($statusCounts['confirmed'] ?? 0) + ($statusCounts['production'] ?? 0),
                'products' => Product::count(),
                'customers' => User::where('role', User::ROLE_USER)->count(),
                'unread' => Message::where('is_read', false)->count(),
                'waitingPayment' => Order::where('payment_status', 'waiting_verification')->count(),
            ],
            'revenue' => $revenue,
            'monthRevenue' => $monthRevenue,
            'statusCounts' => $statusCounts,
            'chart' => $chart,
            'recentOrders' => Order::with('user')->latest()->take(8)->get(),
        ]);
    }
}
