<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Actions\Type; // nhớ import ở đầu file

class DashboardController extends Controller
{
    public function transactionSummary(Request $request)
    {
        $type  = $request->get('type', 'week'); // week | month
        $month = $request->get('month', now()->month);
        $year  = $request->get('year', now()->year);

        if ($type === 'week') {
            // Lấy toàn bộ giao dịch trong tháng được chọn
            $transactions = Transaction::select(
                DB::raw('DAY(transaction_date) as day'),
                DB::raw("transfer_type"),
                DB::raw("transfer_amount")
            )
                ->whereMonth('transaction_date', $month)
                ->whereYear('transaction_date', $year)
                ->get();

            // Chia thành 4 tuần
            $weeks = [
                'Tuần 1 (1-7)'   => ['in' => 0, 'out' => 0],
                'Tuần 2 (8-14)'  => ['in' => 0, 'out' => 0],
                'Tuần 3 (15-21)' => ['in' => 0, 'out' => 0],
                'Tuần 4 (22-31)' => ['in' => 0, 'out' => 0],
            ];

            foreach ($transactions as $t) {
                if ($t->day >= 1 && $t->day <= 7) {
                    $week = 'Tuần 1 (1-7)';
                } elseif ($t->day >= 8 && $t->day <= 14) {
                    $week = 'Tuần 2 (8-14)';
                } elseif ($t->day >= 15 && $t->day <= 21) {
                    $week = 'Tuần 3 (15-21)';
                } else {
                    $week = 'Tuần 4 (22-31)';
                }

                if ($t->transfer_type === 'in') {
                    $weeks[$week]['in'] += $t->transfer_amount;
                } else {
                    $weeks[$week]['out'] += $t->transfer_amount;
                }
            }

            $result = [];
            foreach ($weeks as $label => $values) {
                $result[] = [
                    'period'    => $label,
                    'total_in'  => $values['in'],
                    'total_out' => $values['out'],
                ];
            }

            return response()->json($result);
        } elseif ($type === 'month') {
            // Gom theo tháng trong năm được chọn
            $query = Transaction::select(
                DB::raw('DATE_FORMAT(transaction_date, "%Y-%m") as period'),
                DB::raw("SUM(CASE WHEN transfer_type = 'in' THEN transfer_amount ELSE 0 END) as total_in"),
                DB::raw("SUM(CASE WHEN transfer_type = 'out' THEN transfer_amount ELSE 0 END) as total_out")
            )
                ->whereYear('transaction_date', $year)
                ->groupBy('period')
                ->orderBy('period', 'asc')
                ->get();

            return response()->json($query);
        }
    }
    public function transactionPie(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year  = $request->get('year', now()->year);

        $summary = Transaction::select(
            DB::raw("SUM(CASE WHEN transfer_type = 'in' THEN transfer_amount ELSE 0 END) as total_in"),
            DB::raw("SUM(CASE WHEN transfer_type = 'out' THEN transfer_amount ELSE 0 END) as total_out")
        )
            ->whereMonth('transaction_date', $month)
            ->whereYear('transaction_date', $year)
            ->first();

        return response()->json($summary);
    }
    public function topProducts(Request $request)
{
    $currentMonth = Carbon::now()->month;
    $currentYear  = Carbon::now()->year;

    // Lấy top 3 sản phẩm có số lượng bán nhiều nhất trong tháng
    $topProducts = DB::table('orders')
        ->select('product_id', DB::raw('COUNT(*) as total_sales'))
        ->whereMonth('created_at', $currentMonth)
        ->whereYear('created_at', $currentYear)
        ->groupBy('product_id')
        ->orderByDesc('total_sales')
        ->take(3)
        ->get();

    // Join sang bảng product để lấy thông tin chi tiết
    $products = Product::with('user')
        ->whereIn('id', $topProducts->pluck('product_id'))
        ->get()
        ->map(function ($product) use ($topProducts) {
            $sales = $topProducts->firstWhere('product_id', $product->id)->total_sales ?? 0;
            $product->total_sales = $sales;
            return $product;
        });

    return view('admin.dashboards.index', [
        'topProducts' => $products,
        'currentMonth' => $currentMonth,
        'currentYear' => $currentYear,
    ]);
}


    public function productTypeStats()
    {
        // Lấy thống kê số lượng sản phẩm theo type
        $typeStats = Product::where('status', 'active')
            ->select('type', DB::raw('COUNT(*) as total'))
            ->groupBy('type')
            ->pluck('total', 'type')
            ->toArray();

        // Duyệt toàn bộ danh mục trong Type::$list
        $labels = [];
        $values = [];
        foreach (\App\Actions\Type::$list as $key => $name) {
            $labels[] = $name;
            $values[] = $typeStats[$key] ?? 0;
        }

        return response()->json([
            'labels' => $labels,
            'values' => $values,
        ]);
    }
    public function userGrowth(Request $request)
    {
        $year = $request->get('year', now()->year);

        // Đếm số user đăng ký mới theo từng tháng trong năm
        $growth = \App\Models\User::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as total')
        )
            ->whereYear('created_at', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // Chuẩn bị dữ liệu cho biểu đồ
        $months = ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12'];
        $values = [];
        foreach ($months as $m) {
            $values[] = $growth[$m] ?? 0;
        }

        return response()->json([
            'labels' => ['Th1', 'Th2', 'Th3', 'Th4', 'Th5', 'Th6', 'Th7', 'Th8', 'Th9', 'Th10', 'Th11', 'Th12'],
            'values' => $values,
            'year' => $year
        ]);
    }
    public function recentTransactions()
    {
        try {
            $transactions = \App\Models\Transaction::select(
                'id',
                'email',
                'transfer_amount',
                'transfer_type',
                'transaction_date'
            )
                ->orderByDesc('transaction_date')
                ->take(5)
                ->get();

            // Trả về dữ liệu JSON chuẩn
            return response()->json($transactions);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Không thể lấy dữ liệu giao dịch.',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}