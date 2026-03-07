<?php

namespace App\Http\Controllers\Users\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
Use App\Models\Order;
use App\Models\Order_Details;
use App\Models\User;
use App\Models\Product;
use App\Models\UserEvent;
use Illuminate\Support\Facades\DB;
use App\Models\Feedback;

class AdminController extends Controller
{
    public function login(){
        return view("users_admin.navigations.auth");
    }

    public function auth(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credentials = $request->only('email', 'password');
        if (Auth::validate($credentials)) {
            $user = User::where('email', $request->email)->first();

            if ($user && $user->role === 'Admin') {
                session(['pending_email' => $request->email]);

                return redirect()
                    ->route('admin.login') 
                    ->with('openModal', true)
                    ->with('success', 'Login successful! Please enter your verification code.');
            } else {
                return redirect()
                ->route('admin.login')
                ->with(['error' => 'Access denied. You are not an admin.']);
            }
        }

        return redirect()
                ->route('admin.login')
                ->with(['error' => 'Invalid credentials.']);
    }
    
        public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => 'required',
        ]);

        $email = session('pending_email');
        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('admin.login')->withErrors(['error' => 'Session expired. Please log in again.']);
        }

        $validCode = env('SECURITY_CODE');

        if ($request->code === $validCode) {
            Auth::login($user);
            session()->forget('pending_email');
            return redirect()->route('admin.dashboard')->with('success', 'Verification successful! Welcome.');
        }

            return redirect()->route('admin.login') ->with('error', 'Invalid Verification Code.');
    }


            
    public function dashboard()
    {
        $productFilter = request('product_filter', 'most_sell');
        $customerFilter = request('customer_filter', 'most_sell');

        if ($productFilter == 'most_sell') {
            } elseif ($productFilter == 'latest') {
            } elseif ($productFilter == 'highest_revenue') {
            }

        if ($customerFilter == 'most_sell') {
            } elseif ($customerFilter == 'latest') {
            } elseif ($customerFilter == 'highest_revenue') {
            }

        $currentMonth = now()->format('M');

        /* BASIC COUNTS*/

        $totalOrders   = Order::count();
        $totalProducts = Product::count();
        $totalUsers    = User::where('role', 'client')->count();

        /* ORDER STATUS */

        $orderStatuses = Order::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        /* SALES */

        $sales = [
            'today' => Order::whereDate('created_at', today())->sum('totalBill'),

            'yesterday' => Order::whereDate('created_at', today()->subDay())->sum('totalBill'),

            'this_week' => Order::whereBetween('created_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])->sum('totalBill'),

            'this_month' => Order::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('totalBill'),

            'last_month' => Order::whereMonth('created_at', now()->subMonth()->month)
                ->whereYear('created_at', now()->subMonth()->year)
                ->sum('totalBill'),
        ];

        /* USER INSIGHTS (12 MONTHS) */

        $months = range(1, 12);

        $activeUsersRaw = UserEvent::whereNotNull('user_id')
            ->whereYear('created_at', now()->year)
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(DISTINCT user_id) as total'))
            ->groupBy('month')
            ->pluck('total', 'month');

        $newUsersRaw = User::whereYear('created_at', now()->year)
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(*) as total'))
            ->groupBy('month')
            ->pluck('total', 'month');

        $guestUsersRaw = UserEvent::whereNotNull('guest_user_id')
            ->whereYear('created_at', now()->year)
            ->select(DB::raw('MONTH(created_at) as month'), DB::raw('COUNT(DISTINCT guest_user_id) as total'))
            ->groupBy('month')
            ->pluck('total', 'month');

        $activeData = [];
        $newData = [];
        $guestData = [];

        foreach ($months as $month) {
            $activeData[] = $activeUsersRaw[$month] ?? 0;
            $newData[]    = $newUsersRaw[$month] ?? 0;
            $guestData[]  = $guestUsersRaw[$month] ?? 0;
        }

        /* PRODUCTS SOLD */

        $productsSold = Order_Details::select(
                'product_id',
                DB::raw('SUM(quantity) as units_sold')
            )
            ->whereHas('order', function ($query) {
                $query->where('status', 'Completed');
            })
            ->groupBy('product_id')
            ->with('product')
            ->get()
            ->map(function ($item) {
                $price = $item->product->price ?? 0;

                return [
                    'product_id' => $item->product_id,
                    'name'       => $item->product->name ?? 'Unknown',
                    'image'      => $item->product->image ?? null,
                    'price'      => $price,
                    'units_sold' => $item->units_sold,
                    'revenue'    => $price * $item->units_sold,
                ];
            })
            ->sortByDesc('units_sold')
            ->take(5)
            ->values();

        /* TOP CUSTOMERS */

        $topCustomers = Order::select(
                'user_id',
                DB::raw('SUM(totalBill) as total_spent'),
                DB::raw('COUNT(order_number) as total_orders')
            )
            ->where('status', 'Completed')
            ->groupBy('user_id')
            ->with('user')
            ->get()
            ->map(function ($item) {
                return [
                    'user_name'   => optional($item->user)->firstname . ' ' . optional($item->user)->lastname,
                    'units_order' => $item->total_orders,
                    'revenue'     => $item->total_spent,
                ];
            })
            ->sortByDesc('revenue')
            ->take(5)
            ->values();

        /* DAILY COMPARISONS */

        // Orders
        $todayOrders     = Order::whereDate('created_at', today())->count();
        $yesterdayOrders = Order::whereDate('created_at', today()->subDay())->count();

        $difference = $todayOrders - $yesterdayOrders;

        $percentageChange = $yesterdayOrders > 0
            ? ($difference / $yesterdayOrders) * 100
            : ($todayOrders > 0 ? 100 : 0);

        // Users
        $todayUsers = User::where('role', 'client')
            ->whereDate('created_at', today())
            ->count();

        $yesterdayUsers = User::where('role', 'client')
            ->whereDate('created_at', today()->subDay())
            ->count();

        $userDifference = $todayUsers - $yesterdayUsers;

        $userPercentage = $yesterdayUsers > 0
            ? ($userDifference / $yesterdayUsers) * 100
            : ($todayUsers > 0 ? 100 : 0);

        // Revenue
        $todayRevenue = Order::whereDate('created_at', today())
            ->where('status', 'Completed')
            ->sum('totalBill');

        $yesterdayRevenue = Order::whereDate('created_at', today()->subDay())
            ->where('status', 'Completed')
            ->sum('totalBill');

        $revenueDifference = $todayRevenue - $yesterdayRevenue;

        $revenuePercentage = $yesterdayRevenue > 0
            ? ($revenueDifference / $yesterdayRevenue) * 100
            : ($todayRevenue > 0 ? 100 : 0);

        // Items Sold
        $todayItemsSold = Order_Details::whereHas('order', function ($query) {
                $query->where('status', 'Completed')
                    ->whereDate('created_at', today());
            })
            ->sum('quantity');

        $yesterdayItemsSold = Order_Details::whereHas('order', function ($query) {
                $query->where('status', 'Completed')
                    ->whereDate('created_at', today()->subDay());
            })
            ->sum('quantity');

        $itemDifference = $todayItemsSold - $yesterdayItemsSold;

        $itemPercentage = $yesterdayItemsSold > 0
            ? ($itemDifference / $yesterdayItemsSold) * 100
            : ($todayItemsSold > 0 ? 100 : 0);

        return view('users_admin.navigations.dashboard', compact(
            'totalOrders',
            'totalProducts',
            'totalUsers',
            'orderStatuses',
            'currentMonth',
            'difference',
            'percentageChange',
            'todayRevenue',
            'revenueDifference',
            'revenuePercentage',
            'todayUsers',
            'userDifference',
            'userPercentage',
            'todayItemsSold',
            'yesterdayItemsSold',
            'itemDifference',
            'itemPercentage',
            'sales',
            'activeData',
            'newData',
            'guestData',
            'productsSold',
            'topCustomers'
        ));
    }

    public function feedbackReply(Request $request){
        $id = $request->input('id');
        $reply = $request->input('replyInput');
        $update = Feedback::where('id', $id)->update([
            'admin_reply' => $reply,
        ]);
        if(!$update){
            return redirect()->back()->with('error', 'Reply not sent');
        }
         return redirect()->back()->with('success', 'Reply Sent');
    }
}
// $totalOrders = Order::count();
// $completed = Order::where('status', 'completed')->count();
// $pending = Order::where('status', 'pending')->count();
// $cancelled = Order::where('status', 'cancelled')->count();
// $refunded = Order::where('status', 'refunded')->count();

// $ordersData = [
//     'labels' => ["Total", "Completed", "Pending", "Cancelled", "Refunded"],
//     'values' => [$totalOrders, $completed, $pending, $cancelled, $refunded]
// ];
// return view('analytics', [
//     'charts' => [
//         'orders' => $ordersData,
//         'sales' => $salesTimeData,
//         'product' => $productData,
//         'value' => $valueData,
//     ]
// ]);

// const charts = @json($charts);

// createChart("ordersChart", "doughnut", charts.orders.labels, charts.orders.values);
// createChart("salesTimeChart", "line", charts.sales.labels, charts.sales.values);
// createChart("productChart", "bar", charts.product.labels, charts.product.values);
// createChart("valueChart", "bar", charts.value.labels, charts.value.values);