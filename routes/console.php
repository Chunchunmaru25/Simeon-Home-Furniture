<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;
use App\Services\MailerService;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('app:delete-expired-user-events')->monthly();

// Schedule::call(function () {
//     $orderReminder = DB::table('orders')
//         ->where('created_at', '<=', now()->subMinutes(5))
//         ->select('email', 'order_number', 'firstname')
//         ->first();
        
//     if($orderReminder){
//             MailerService::send(
//                 $orderReminder->email,
//                 'Placed Order',
//                 "Hi, {$orderReminder->firstname}!",
//                 "Your Order Successfully Placed. Your Order Number is {$orderReminder->order_number}",
//                 route('MyAccount.orders', ['order_number' => $orderReminder->order_number]),
//                 "Check Here",
//             );
//     }
// })->hourly();

Schedule::command('queue:work --stop-when-empty')->everyMinute();
// Schedule::command('backup:run')->dailyAt('02:00');
// Schedule::command('backup:clean')->dailyAt('03:00');
// Schedule::command('backup:monitor')->dailyAt('04:00');
// Schedule::command('backup:notify')->dailyAt('05:00');
// Schedule::command('backup:list')->dailyAt('06:00');
// Schedule::command('backup:run --only-db')->weeklyOn(1, '02:00');