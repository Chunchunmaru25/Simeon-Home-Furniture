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
        'events.*.product_id' => 'required|string',
        'events.*.action' => 'required|string',
        'events.*.weight' => 'required|numeric',
        'events.*.timestamp' => 'nullable|date',
        'events.*.visit_id' => 'nullable|string',  
    ]);

    $userId = Auth::user()->getRawOriginal('user_id');

    foreach ($request->events as $event) {
        $category = $this->actionCategoryMap[$event['action']] ?? 'analytics';

        $eventTime = isset($event['timestamp']) ? Carbon::parse($event['timestamp']) : now();

        $query = UserEvent::where('user_id', $userId)
            ->where('product_id', $event['product_id'])
            ->where('action', $event['action']);

        if ($event['action'] === 'scroll-depth' && isset($event['visit_id'])) {
            $query->where('visit_id', $event['visit_id']);
        }

        $existingEvent = $query->latest('created_at')->first();

        if ($existingEvent && $existingEvent->created_at->gt($eventTime->copy()->subHours(24))) {
            if ($event['action'] === 'scroll-depth') {
                $existingEvent->update([
                    'weight'     => max($existingEvent->weight, $event['weight']),
                    'updated_at' => now(),
                    'expires_at' => Carbon::now('Asia/Manila')->addDay(),
                ]);
            } else {
                $existingEvent->update([
                    'weight'     => $existingEvent->weight + $event['weight'],
                    'updated_at' => now(),
                    'expires_at' => Carbon::now('Asia/Manila')->addDay(),
                ]);
            }
        } else {
            UserEvent::create([
                'user_id'    => $userId,
                'guest_user_id' => null,  
                'product_id' => $event['product_id'],
                'action'     => $event['action'],
                'weight'     => $event['weight'],
                'category'   => $category,
                'visit_id'   => $event['visit_id'] ?? null,  
                'created_at' => $eventTime,
                'updated_at' => now(),
                'expires_at' => now()->addHours(24),
            ]);
        }
    }

    return response()->json(['status' => 'ok']);
}

    public function storeGuest(Request $request)
{
    $request->validate([
        'guest_user_id' => 'required|string',
        'product_id'    => 'required|string',
        'action'        => 'required|string',
        'weight'        => 'required|numeric',
        'timestamp'     => 'nullable|date',
        'visit_id'      => 'nullable|string', 
    ]);

    try {
        $category = $this->actionCategoryMap[$request->action] ?? 'analytics';

        $eventTime = $request->timestamp
            ? Carbon::parse($request->timestamp)
            : now();

        $query = UserEvent::where('guest_user_id', $request->guest_user_id)
            ->where('product_id', $request->product_id)
            ->where('action', $request->action);

        if ($request->action === 'scroll-depth' && $request->visit_id) {
            $query->where('visit_id', $request->visit_id);
        }

        $existingEvent = $query->first();

        if ($existingEvent) {
            if ($request->action === 'scroll-depth') {
                $existingEvent->update([
                    'weight'     => max($existingEvent->weight, $request->weight),
                    'updated_at' => now(),
                    'expires_at' => Carbon::now('Asia/Manila')->addHours(24),
                ]);
            } else {
                $existingEvent->update([
                    'weight'     => $existingEvent->weight + $request->weight,
                    'updated_at' => now(),
                    'expires_at' => Carbon::now('Asia/Manila')->addHours(24),
                ]);
            }
        } else {
            UserEvent::create([
                'user_id'       => null,
                'guest_user_id' => $request->guest_user_id,
                'product_id'    => $request->product_id,
                'action'        => $request->action,
                'weight'        => $request->weight,
                'category'      => $category,
                'visit_id'      => $request->visit_id,  // Added
                'created_at'    => $eventTime,
                'updated_at'    => now(),
                'expires_at'    => Carbon::now('Asia/Manila')->addHours(24),
            ]);
        }

        return response()->json(['status' => 'ok'], 200);

    } catch (\Exception $e) {
        Log::error('Guest event save failed: ' . $e->getMessage());
        return response()->json(['status' => 'error'], 500);
    }
}

    public function setGuestId(Request $request)
    {
      $guestUserId = $request->input('guest_user_id');
    
    if ($guestUserId) {
        // Optional: save to session for server-side usage
        session(['guest_user_id' => $guestUserId]);
        
        // Also set a server-side cookie so Blade can read it
        return response()->json(['success' => true])
            ->cookie('guest_user_id', $guestUserId, 60*24*30, '/', null, false, false); // 30 days
    }
    
    return response()->json(['success' => false]);
    }
}