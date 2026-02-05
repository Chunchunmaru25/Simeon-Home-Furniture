<?php

namespace App\Http\Controllers\Jerome;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;


class J extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function customerList(Request $request)
    {
        // START QUERY
        $customers = User::where('role', 'Client');

        // 🔍 SEARCH
        if ($request->filled('search')) {
            $search = $request->search;

            $customers->where(function ($q) use ($search) {
                $q->where('firstname', 'like', "%{$search}%")
                    ->orWhere('lastname', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // 📅 DATE FILTER
        if ($request->filled('date')) {
            $customers->whereDate('created_at', $request->date);
        }

        // FINAL EXECUTE
        $customers = $customers->latest()->get();

        // =========================
        // 📊 DASHBOARD COUNTS
        // =========================

        // TOTAL USERS
        $totalUsers = User::where('role', 'Client')->count();

        // ACTIVE USERS
        $activeUsers = User::where('role', 'Client')
            ->where('status', 'Active')
            ->count();

        // NEW USERS (THIS MONTH)
        $newUsers = User::where('role', 'Client')
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        // NEW USERS LAST MONTH
        $lastMonthUsers = User::where('role', 'Client')
            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->whereYear('created_at', Carbon::now()->subMonth()->year)
            ->count();

        // GROWTH PERCENTAGE
        if ($lastMonthUsers > 0) {
            $growthPercent = (($newUsers - $lastMonthUsers) / $lastMonthUsers) * 100;
        } else {
            $growthPercent = $newUsers > 0 ? 100 : 0;
        }

        return view(
            'users_admin.navigations.Customers.list',
            compact('customers', 'totalUsers', 'activeUsers', 'newUsers', 'growthPercent')
        );
    }

    // ✅ EXPORT CUSTOMER LIST
    public function export()
    {
        $customers = User::where('role', 'Client')->get();

        return response()->streamDownload(function () use ($customers) {
            $file = fopen('php://output', 'w');

            fputcsv($file, ['CustomerID', 'FirstName', 'Lastname', 'Email', 'Created At']);

            foreach ($customers as $customer) {
                fputcsv($file, [
                    $customer->user_id,
                    $customer->firstname,
                    $customer->lastname,
                    $customer->email,
                    $customer->created_at->format('Y-m-d'),
                ]);
            }

            fclose($file);
        }, 'customers.csv');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    
}
