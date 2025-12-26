<?php

namespace App\Http\Controllers;
use App\Models\UserEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use App\Models\User;
use Carbon\Carbon;

use function Laravel\Prompts\alert;

class UserEventController extends Controller
{
    // EventController.php
    protected $actionCategoryMap;
    public function __construct()
    {
        $this->actionCategoryMap = [
            'filter'                 => 'preference',
            'add-to-favorite'        => 'preference',
            'add-to-wishlist'        => 'preference',
            'starred'                => 'preference',
            'like'                   => 'preference',
            'dislike'                => 'preference',
            'search'                 => 'preference',
            'recently-viewed-items'  => 'preference',
            'theme-choice'           => 'preference',
            'clicked'                => 'analytics',
            'view'                   => 'analytics',
            'share'                  => 'analytics',
            'review'                 => 'analytics',
            'time-spent-on-page'     => 'analytics',
            'scroll-depth'           => 'analytics',
            'abandoned-cart'         => 'analytics',
            'session-duration'       => 'analytics',
            'number-of-sessions'     => 'analytics',
            'login'                  => 'essential',
            'session'                => 'essential',
        ];
    }
public function store(Request $request)
{
    if (!Auth::check()) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    $userId = Auth::user()->getRawOriginal('user_id');
    $ts = Carbon::now('Asia/Manila')->format('Y-m-d H:i:s');

    $request->validate([
        'events' => 'required|array',
    ]);
    try {
        foreach ($request->events as $event) {
            $category = $this->actionCategoryMap[$event['action']];

            UserEvent::create([
                'user_id' => $userId, 
                'product_id' => $event['product_id'],
                'action' => $event['action'],
                'weight' => $event['weight'],
                'category' => $category,
                'created_at' => $event['timestamp'] ? Carbon::now('Asia/Manila')->format('Y-m-d H:i:s') : now(),
                'updated_at' => $event['timestamp'] ? Carbon::now('Asia/Manila')->format('Y-m-d H:i:s') : now(),
                'expires_at' => now()->addHours(24),
            ]);
        }
        return;
    } catch (\Exception $e) {
        return; 
    }
}

public function loggedInUsers(Request $request)
{
    $request->validate([
        'events' => 'required|array',
    ]);

    $userId = Auth::user()->getRawOriginal('user_id');

    foreach ($request->events as $event) {
        $category = $this->actionCategoryMap[$event['action']] ?? 'analytics';

        $eventTime = isset($event['timestamp']) ? Carbon::parse($event['timestamp']) : now();

        $existingEvent = UserEvent::where('user_id', $userId)
            ->where('product_id', $event['product_id'])
            ->where('action', $event['action'])
            ->latest('created_at')
            ->first();

        if ($existingEvent && $existingEvent->created_at->gt($eventTime->copy()->subHours(24))) {

            $existingEvent->update([
                'weight'     => $existingEvent->weight + $event['weight'],
                'updated_at' => now(),
                'expires_at' => Carbon::now('Asia/Manila')->addDay(),

            ]);
        } else {
            UserEvent::create([
                'user_id'    => $userId,
                'product_id' => $event['product_id'],
                'action'     => $event['action'],
                'weight'     => $event['weight'],
                'category'   => $category,
                'created_at' => $eventTime,
                'updated_at' => now(),
                'expires_at' => now()->addHours(24),
            ]);
        }
    }

    return response()->json(['status' => 'ok']);
}
}
