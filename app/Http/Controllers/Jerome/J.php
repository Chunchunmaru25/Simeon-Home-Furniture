<?php

namespace App\Http\Controllers\Jerome;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;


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

        return view('users_admin.navigations.Customers.list', compact('customers'));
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $customer = User::findOrFail($id); // <-- default primary key
        $customer->delete();

        return redirect()->back()->with('success', 'Customer deleted successfully.');
    }
}
