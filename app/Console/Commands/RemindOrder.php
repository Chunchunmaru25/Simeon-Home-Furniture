<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;
use App\Services\MailerService;
use App\Models\Notification;

class RemindOrder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:remind-order';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
    //     $admins = DB::table('users')
    //     ->where('role', 'admin')
    //     ->pluck('user_id')
    //     ->toArray();

    //   $orders = DB::table('orders')
    //     ->where('created_at', '<=', now()->subMinutes(5))
    //     ->select('id', 'email', 'order_number', 'firstname')
    //     ->get();

    //     foreach ($admins as $adminId) {
    //         $user_id = $adminId->getRawOriginal);
    //         Notification::create([
    //             'user_id' => $adminId,
    //             'message' => "New order placed by {$order->firstname}. Order Number: {$order->order_number}",
    //             'link' => route('Admin.orders.show', ['order' => $order->id]),
    //             'is_read' => false,
    //             'created_at' => now(),
    //             'updated_at' => now(),
    //         ]);
    //     }
    }
}
