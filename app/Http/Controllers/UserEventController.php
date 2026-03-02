<?php

namespace App\Http\Controllers;
use App\Models\UserEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use function Laravel\Prompts\alert;

class UserEventController extends Controller
{
    // EventController.php
    protected $actionCategoryMap;
    protected $weightCategoryMap;
    public function __construct()
    {
        $this->actionCategoryMap = [
            'filter'                 => 'preference',
            'add-to-favorite'        => 'preference',
            'add-to-wishlist'        => 'preference',
            'add-to-cart'            => 'preference',
            'starred'                => 'preference',
            'like'                   => 'preference',
            'dislike'                => 'preference',
            'search'                 => 'preference',
            'recently-viewed-items'  => 'preference',
            'theme-choice'           => 'preference',
            'ar_try_on'              => 'preference',
            'clicked'                => 'analytics',
            'view'                   => 'analytics',
            'share'                  => 'analytics',
            'order'                  => 'analytics',
            'purchase'               => 'analytics',
            'review'                 => 'analytics',
            'time-spent-on-page'     => 'analytics',
            'scroll-depth'           => 'analytics',
            'abandoned-cart'         => 'analytics',
            'session-duration'       => 'analytics',
            'number-of-sessions'     => 'analytics',
            'login'                  => 'essential',
            'session'                => 'essential',
        ];

        $this->weightCategoryMap = [
            'filter'                 => 1,
            'add-to-favorite'        => 3,
            'add-to-wishlist'        => 3,
            'add-to-cart'            => 3,
            'starred'                => 3,
            'like'                   => 3,
            'dislike'                => -3,
            'search'                 => 1,
            'recently-viewed-items'  => 1,
            'theme-choice'           => 1,
            'clicked'                => 1,
            'ar_try_on'              => 1,
            'view'                   => 1,
            'share'                  => 1,
            'order'                  => 1,
            'purchase'               => 5,
            'review'                 => 5,
            'time-spent-on-page'     => 1,
            'scroll-depth'           => 1,
            'abandoned-cart'         => 1,
            'session-duration'       => 1,
            'number-of-sessions'     => 1,
            'login'                  => 1,
            'session'                => 1,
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
        'events.*.product_id' => 'required|string',
        'events.*.action'     => 'required|string',
        'events.*.weight'     => 'nullable|numeric',
        'events.*.timestamp'  => 'nullable|date',
    ]);

    try {
        foreach ($request->events as $event) {
            $category  = $this->actionCategoryMap[$event['action']] ?? 'analytics';
            $multiplier = $this->weightCategoryMap[$event['action']] ?? 1;
            $weight    = ($event['weight'] ?? 1) * $multiplier;

            $eventTime = isset($event['timestamp'])
                ? Carbon::parse($event['timestamp'])
                : now();

            UserEvent::create([
                'user_id'    => $userId,
                'guest_user_id' => null,
                'product_id' => $event['product_id'],
                'action'     => $event['action'],
                'weight'     => $weight,
                'category'   => $category,
                'visit_id'   => $event['visit_id'] ?? null,
                'created_at' => $eventTime,
                'updated_at' => $eventTime,           // or now() — your choice
                'expires_at' => Carbon::now('Asia/Manila')->addYears(1),
            ]);
        }

        return response()->json(['status' => 'ok']);
    } catch (\Exception $e) {
        \Log::error('Batch event store failed: ' . $e->getMessage());
        return response()->json(['error' => 'Server error'], 500);
    }
}

/**
 * Logged-in users - always create new record
 */
public function loggedInUsers(Request $request)
{
    $request->validate([
        'events' => 'required|array',
        'events.*.product_id' => 'required|string',
        'events.*.action'     => 'required|string',
        'events.*.weight'     => 'nullable|numeric',
        'events.*.timestamp'  => 'nullable|date',
        'events.*.visit_id'   => 'nullable|string',
    ]);

    $userId = Auth::user()->getRawOriginal('user_id');

    try {
        foreach ($request->events as $event) {
            $category   = $this->actionCategoryMap[$event['action']] ?? 'analytics';
            $multiplier = $this->weightCategoryMap[$event['action']] ?? 1;
            $weight     = ($event['weight'] ?? 1) * $multiplier;

            $eventTime = isset($event['timestamp'])
                ? Carbon::parse($event['timestamp'])
                : now();

            UserEvent::create([
                'user_id'       => $userId,
                'guest_user_id' => null,
                'product_id'    => $event['product_id'],
                'action'        => $event['action'],
                'weight'        => $weight,
                'category'      => $category,
                'visit_id'      => $event['visit_id'] ?? null,
                'created_at'    => $eventTime,
                'updated_at'    => now(),
                'expires_at'    => Carbon::now('Asia/Manila')->addYears(1),
            ]);
        }

        return response()->json(['status' => 'ok']);
    } catch (\Exception $e) {
        \Log::error('Logged-in events failed: ' . $e->getMessage());
        return response()->json(['error' => 'Server error'], 500);
    }
}

/**
 * Guest users - always create new record (no update)
 */
public function storeGuest(Request $request)
{
    $request->validate([
        'guest_user_id' => 'required|string',
        'product_id'    => 'required|string',
        'action'        => 'required|string',
        'weight'        => 'nullable|numeric',
        'timestamp'     => 'nullable|date',
        'visit_id'      => 'nullable|string',
    ]);

    try {
        $category   = $this->actionCategoryMap[$request->action] ?? 'analytics';
        $multiplier = $this->weightCategoryMap[$request->action] ?? 1;
        $weight     = ($request->weight ?? 1) * $multiplier;

        $eventTime = $request->timestamp
            ? Carbon::parse($request->timestamp)
            : now();

        UserEvent::create([
            'user_id'       => null,
            'guest_user_id' => $request->guest_user_id,
            'product_id'    => $request->product_id,
            'action'        => $request->action,
            'weight'        => $weight,
            'category'      => $category,
            'visit_id'      => $request->visit_id,
            'created_at'    => $eventTime,
            'updated_at'    => now(),
            'expires_at'    => Carbon::now('Asia/Manila')->addYears(1),
        ]);

        return response()->json(['status' => 'ok'], 200);
    } catch (\Exception $e) {
        Log::error('Guest event save failed: ' . $e->getMessage());
        return response()->json(['status' => 'error', 'message' => 'Failed to save event'], 500);
    }
}

    public function setGuestId(Request $request)
{
    $existingGuestId = $request->cookie('guest_user_id');

    $newGuestId = Str::uuid()->toString();

    session(['guest_user_id' => $newGuestId]);

    return response()->json(['success' => true, 'guest_user_id' => $newGuestId])
                     ->cookie('guest_user_id', $newGuestId, 60*24*30, '/', null, false, false);
}

}