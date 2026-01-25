<?php

use Illuminate\Support\Facades\Auth;
use App\Models\UserEvent;

// Step 1: Check user status
if (Auth::check()) {
    $user = Auth::user();

    // Get the raw value from DB, bypassing accessors
    $encryptId = $user->getAttributes()['user_id'];
    $user_id = $encryptId; // keep it encrypted if you want raw value

    $userType = 'logged_in';
    echo "User is logged in. raw user_id = {$user_id}\n <br>";
} else {
    $guest_user_id = request()->cookie('guest_user_id');
    $user_id = $guest_user_id;
    $userType = 'guest';
    echo "User is a guest. guest_user_id = {$user_id}\n <br>";
}
echo '<br>';
// Step 2: Fetch User Events
$eventsQuery = UserEvent::query();

if ($userType === 'logged_in') {
    $events = $eventsQuery
        ->where('user_id', $user_id)
        ->get(['id', 'product_id', 'weight'])
        ->toArray();
} else {
    $events = $eventsQuery
        ->where('guest_user_id', $user_id)
        ->get(['id', 'product_id', 'weight'])
        ->toArray();
}

// Display fetched events
echo "\nFetched User Events:\n<br><br>";
if (!empty($events)) {
    foreach ($events as $event) {
        echo "Event ID: {$event['id']}<br>, Product ID: {$event['product_id']}<br>, Weight: {$event['weight']}\n <br><br>";
    }
} else {
    echo "No events found for this user.\n <br>";
}
?>
<script>
    // Make the server-side cookie available to JS
    const GUEST_USER_ID = "{{ request()->cookie('guest_user_id') ?? '' }}";
    console.log('Guest User ID from server-side:', GUEST_USER_ID);
</script>
