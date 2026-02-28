<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Order;
use App\Models\Order_Details;
use App\Models\OrdersHistory;
use App\Models\OrderDetailsHistory;

class UnFeedbackOrder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:un-feedback-order';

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
        $oneMonthAgo = Carbon::now()->subMonth()->startOfDay();

        $oldOrders = Order::query()
            ->where('orderStatus', 'torate')    
            ->where('created_at', '<', $oneMonthAgo)
            ->cursor(); 

        foreach ($oldOrders as $order) {
            DB::transaction(function () use ($order, &$count) {
                $orderData = $order->toArray();
                unset($orderData['id']);
                $orderData['updated_at'] = now();           // optional but useful
                $orderData['reason']        = 'Auto-archive (older than 1 month)';

                OrdersHistory::create($orderData);

                $details = Order_Details::where('order_number', $order->order_number)->get();

                foreach ($details as $detail) {
                    $detailData = $detail->toArray();
                    unset($detailData['id']);
                    OrderDetailsHistory::create($detailData);
                }

                Order_Details::where('order_number', $order->order_number)->delete();
                $order->delete();

            });
        }

    }
}
