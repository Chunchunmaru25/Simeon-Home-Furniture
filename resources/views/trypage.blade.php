<?php
use App\Models\t_addproduct;
use App\Models\Product;
use App\Models\Category\Section\Products_Color;
use App\Models\Category\Section\Products_Material;
use App\Models\Category\Section\Products_Slug;
use App\Models\Category\Section\Products_Type;
use App\Models\Category\Section\Products_Room;

use App\Models\Category\Pivot\Pivot_Color;
use App\Models\Category\Pivot\Pivot_Material;
use App\Models\Category\Pivot\Pivot_Type;
use App\Models\Category\Pivot\Pivot_Slug;
use App\Models\Category\Pivot\Pivot_Room;
use App\Models\Inventory;
use App\Models\discount;
use App\Models\UserEvent;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Polyfill\Uuid\Uuid;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;
use Illuminate\Validation\ValidationException;
use function Symfony\Component\Translation\t;
use Illuminate\Support\Facades\File;

// **Step 1: Check User Status**
echo '<h3>Step 1: Check User Status</h3>';
if (Auth::check()) {
    $user = Auth::user();
    $encryptId = $user->getAttributes()['user_id'];
    $user_id = $encryptId;
    $userType = 'logged_in';
    echo "User is logged in. User ID: {$user_id}<br>";
} else {
    $guest_user_id = request()->cookie('guest_user_id');
    $user_id = $guest_user_id;
    $userType = 'guest';
    echo "User is a guest. Guest User ID: {$user_id}<br>";
}
echo '<hr>';

// **Step 2: Fetch User Events**
echo '<h3>Step 2: Fetch User Events</h3>';
$eventsQuery = UserEvent::query();
$events = $eventsQuery
    ->where($userType === 'logged_in' ? 'user_id' : 'guest_user_id', $user_id)
    ->get(['id', 'product_id', 'weight', 'action'])
    ->toArray();
echo 'Fetched ' . count($events) . ' events.<br>';
echo '<hr>';

// **Step 3: Merge Events by Product ID and Action**
echo '<h3>Step 3: Merge Events by Product ID and Action</h3>';
$mergedEvents = [];
foreach ($events as $event) {
    $key = $event['product_id'] . '_' . $event['action'];
    if (!isset($mergedEvents[$key])) {
        $mergedEvents[$key] = [
            'product_id' => $event['product_id'],
            'action' => $event['action'],
            'weight' => $event['weight'],
            'original_ids' => [$event['id']],
        ];
        echo "Created new merged key: {$key}, initial weight: {$event['weight']}<br>";
    } else {
        $mergedEvents[$key]['weight'] += $event['weight'];
        $mergedEvents[$key]['original_ids'][] = $event['id'];
        echo "Updated merged key: {$key}, new total weight: {$mergedEvents[$key]['weight']}<br>";
    }
}
$mergedEvents = array_values($mergedEvents);
echo 'Total merged events: ' . count($mergedEvents) . '<br>';
echo '<hr>';

// **Step 4: Group Merged Events by Product ID**
echo '<h3>Step 4: Group Merged Events by Product ID</h3>';
$groupedByProduct = [];
foreach ($mergedEvents as $event) {
    $groupedByProduct[$event['product_id']][] = $event;
}
echo 'Grouped into ' . count($groupedByProduct) . ' product groups.<br>';
echo '<hr>';

// **Step 5: Calculate Total Weight per Product and Rank**
echo '<h3>Step 5: Calculate Total Weight per Product and Rank</h3>';
$totalWeightPerProduct = [];
foreach ($groupedByProduct as $productId => $events) {
    $totalWeight = array_sum(array_column($events, 'weight'));
    $totalWeightPerProduct[$productId] = $totalWeight;
    echo "Product ID: {$productId}, Total Weight: {$totalWeight}<br>";
}
arsort($totalWeightPerProduct);
echo 'Products ranked by total weight.<br>';
echo '<hr>';

// **Step 6: Group Pivot Codes by Product ID**
echo '<h3>Step 6: Group Pivot Codes by Product ID</h3>';
$groupedPivotCodes = [];
foreach (Pivot_Color::all(['product_id', 'colors_code']) as $item) {
    $groupedPivotCodes[$item->product_id]['colors'][] = $item->colors_code;
}
echo 'Loaded colors for ' . count($groupedPivotCodes) . ' products.<br>';
foreach (Pivot_Material::all(['product_id', 'materials_code']) as $item) {
    $groupedPivotCodes[$item->product_id]['materials'][] = $item->materials_code;
}
echo 'Loaded materials.<br>';
foreach (Pivot_Type::all(['product_id', 'types_code']) as $item) {
    $groupedPivotCodes[$item->product_id]['types'][] = $item->types_code;
}
echo 'Loaded types.<br>';
foreach (Pivot_Slug::all(['product_id', 'slugs_code']) as $item) {
    $groupedPivotCodes[$item->product_id]['slugs'][] = $item->slugs_code;
}
echo 'Loaded slugs.<br>';
foreach (Pivot_Room::all(['product_id', 'rooms_code']) as $item) {
    $groupedPivotCodes[$item->product_id]['rooms'][] = $item->rooms_code;
}
echo 'Loaded rooms.<br>';
echo '<hr>';

// **Step 7: Generate Ranked Product Recommendations**
echo '<h3>Step 7: Generate Ranked Product Recommendations</h3>';
$rank = 1;
$rankedRecommendations = [];

foreach ($totalWeightPerProduct as $currentProductId => $totalWeight) {
    echo "<b>Processing Rank {$rank} - Product ID: {$currentProductId}</b><br>";
    $alreadyRecommended = [];
    $currentColors = $groupedPivotCodes[$currentProductId]['colors'] ?? [];
    $currentMaterials = $groupedPivotCodes[$currentProductId]['materials'] ?? [];
    $currentTypes = $groupedPivotCodes[$currentProductId]['types'] ?? [];
    $currentSlugs = $groupedPivotCodes[$currentProductId]['slugs'] ?? [];
    $currentRooms = $groupedPivotCodes[$currentProductId]['rooms'] ?? [];
    $matches = [];
    foreach ($groupedPivotCodes as $otherProductId => $codes) {
        if ($otherProductId === $currentProductId || in_array($otherProductId, $alreadyRecommended)) {
            continue;
        }
        $similarities = [];
        foreach (
            [
                'colors' => [$currentColors, $codes['colors'] ?? []],
                'materials' => [$currentMaterials, $codes['materials'] ?? []],
                'types' => [$currentTypes, $codes['types'] ?? []],
                'slugs' => [$currentSlugs, $codes['slugs'] ?? []],
                'rooms' => [$currentRooms, $codes['rooms'] ?? []],
            ]
            as $key => [$current, $other]
        ) {
            $common = array_intersect($current, $other);
            if (!empty($common)) {
                $similarities[$key] = $common;
            }
        }
        $score = array_sum(array_map('count', $similarities));
        if ($score > 0) {
            $matches[$otherProductId] = ['score' => $score, 'similarities' => $similarities];
        }
    }
    uasort($matches, fn($a, $b) => $b['score'] <=> $a['score']);
    $MAX_RECOMMENDATIONS = PHP_INT_MAX;
    $topMatches = array_slice($matches, 0, $MAX_RECOMMENDATIONS, true);
    echo 'Found ' . count($topMatches) . ' matches for this product.<br>';
    if (!empty($topMatches)) {
        foreach ($topMatches as $recProductId => $data) {
            $alreadyRecommended[] = $recProductId;
            $rankedRecommendations[$rank][] = $recProductId;
            echo "Recommended Product ID: {$recProductId}<br>";
        }
    } else {
        echo 'No recommendations found.<br>';
    }
    echo '<hr>';
    $rank++;
}

// **Step 8: Sort Recommendations (De-duplicate)**
echo '<h3>Step 8: Sort Recommendations (De-duplicate)</h3>';
$alreadyShown = [];
$finalRanking = [];

foreach ($rankedRecommendations as $rank => $products) {
    echo "Processing rank {$rank} with " . count($products) . ' products.<br>';
    $newProducts = array_filter($products, fn($pid) => !in_array($pid, $alreadyShown));
    $finalRanking[$rank] = $newProducts;
    echo 'New products after de-duplication: ' . count($newProducts) . '<br>';
    foreach ($newProducts as $pid) {
        $alreadyShown[] = $pid;
    }
}
echo '<hr>';

// **Step 9: Find Remaining Products Not Included**
echo '<h3>Step 9: Find Remaining Products Not Included</h3>';
$excludedProductIds = $alreadyShown;
$remainingProducts = Product::whereNotIn('product_id', $excludedProductIds)->get();
echo 'Remaining products: ' . $remainingProducts->count() . '<br>';
echo '<hr>';

// **Step 10: Create Final Merged Product Order**
echo '<h3>Step 10: Create Final Merged Product Order</h3>';
$finalOrderedProducts = [];

ksort($finalRanking);

foreach ($finalRanking as $rank => $products) {
    echo "Adding products from rank {$rank}: " . count($products) . '<br>';
    foreach ($products as $productId) {
        $finalOrderedProducts[] = $productId;
    }
}

if ($remainingProducts->isNotEmpty()) {
    echo 'Adding ' . $remainingProducts->count() . ' remaining products.<br>';
    foreach ($remainingProducts as $product) {
        $finalOrderedProducts[] = $product->product_id;
    }
}
echo 'Total final ordered products: ' . count($finalOrderedProducts) . '<br>';
echo '<hr>';

// **Step 11: Display Final Ordered Product IDs**
echo '<h3>Step 11: Display Final Ordered Product IDs</h3>';
echo '<b>Final Ordered Product IDs:</b><br><br>';
foreach ($finalOrderedProducts as $index => $productId) {
    echo $index + 1 . '. ' . $productId . '<br><br>';
}

?>
