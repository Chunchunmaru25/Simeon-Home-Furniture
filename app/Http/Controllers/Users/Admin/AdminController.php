<?php

namespace App\Http\Controllers\Users\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
Use App\Models\Order;
use App\Models\User;
use App\Models\Product;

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


    public function dashboard(){
        // Basic Counts
        $totalOrders = Order::count();
        $totalProducts = Product::count();
        $totalUsers = User::where('role','client')->count();
        $totalRevenue = Order::sum('totalBill'); // make sure column exists

            // Order Status Data (example structure)
        $processing = Order::where('status', 'Processing')->count();
        $inTransit  = Order::where('status', 'In Transit')->count();
        $delivered  = Order::where('status', 'Delivered')->count();
        $canceled   = Order::where('status', 'Canceled')->count();


        $customers = User::latest()->take(5)->get();
        $products = Product::latest()->take(5)->get();


        return view('users_admin.navigations.dashboard', compact(
            'totalUsers',
            'totalProducts',
            'totalOrders',
            'totalRevenue',
            'processing',
            'inTransit',
            'delivered',
            'canceled',
            'products',
            'customers'
        ));
    }

}

/*public function dashboard()
{
    // Basic Counts
    $totalOrders = Order::count();
    $totalProducts = Product::count();
    $totalUsers = User::count();
    $totalRevenue = Order::sum('totalBill');

    // Order Status Data (example structure)
    $processing = Order::where('status', 'Processing')->count();
    $inTransit  = Order::where('status', 'In Transit')->count();
    $delivered  = Order::where('status', 'Delivered')->count();
    $canceled   = Order::where('status', 'Canceled')->count();

    // Product Category Count (adjust if you have category column)
    $categoryData = Product::selectRaw('category, COUNT(*) as total')
        ->groupBy('category')
        ->pluck('total', 'category');

    // Latest Products
    $products = Product::latest()->take(5)->get();

    // Top Customers (based on revenue)
    $customers = Order::selectRaw('user_id, COUNT(*) as total_orders, SUM(totalBill) as total_spent')
        ->groupBy('user_id')
        ->with('user')
        ->take(5)
        ->get();

    return view('users_admin.navigations.dashboard', compact(
        'totalOrders',
        'totalProducts',
        'totalUsers',
        'totalRevenue',
        'processing',
        'inTransit',
        'delivered',
        'canceled',
        'categoryData',
        'products',
        'customers'
    ));
}
*/