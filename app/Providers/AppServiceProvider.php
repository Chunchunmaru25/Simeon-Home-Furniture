<?php

namespace App\Providers;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Services\ProductRecommendationService;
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
use App\Models\UserEvent;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
         View::composer('*', function ($view) {
            if (Auth::check()) {
                $user = Auth::user();
                $encryptId = $user->getAttributes()['user_id'];
                $user_id = $encryptId;
                $userType = 'logged_in';
            } else {
                $guest_user_id = request()->cookie('guest_user_id');
                $user_id = $guest_user_id;
                $userType = 'guest';
            }

            $eventsQuery = UserEvent::query();
            $events = $eventsQuery
                ->where($userType === 'logged_in' ? 'user_id' : 'guest_user_id', $user_id)
                ->get(['id', 'product_id', 'weight', 'action'])
                ->toArray();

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
                } else {
                    $mergedEvents[$key]['weight'] += $event['weight'];
                    $mergedEvents[$key]['original_ids'][] = $event['id'];
                }
            }
            $mergedEvents = array_values($mergedEvents);

            $groupedByProduct = [];
            foreach ($mergedEvents as $event) {
                $groupedByProduct[$event['product_id']][] = $event;
            }

            $totalWeightPerProduct = [];
            foreach ($groupedByProduct as $productId => $events) {
                $totalWeight = array_sum(array_column($events, 'weight'));
                $totalWeightPerProduct[$productId] = $totalWeight;
            }
            arsort($totalWeightPerProduct);

            $groupedPivotCodes = [];
            foreach (Pivot_Color::all(['product_id', 'colors_code']) as $item) {
                $groupedPivotCodes[$item->product_id]['colors'][] = $item->colors_code;
            }
            foreach (Pivot_Material::all(['product_id', 'materials_code']) as $item) {
                $groupedPivotCodes[$item->product_id]['materials'][] = $item->materials_code;
            }
            foreach (Pivot_Type::all(['product_id', 'types_code']) as $item) {
                $groupedPivotCodes[$item->product_id]['types'][] = $item->types_code;
            }
            foreach (Pivot_Slug::all(['product_id', 'slugs_code']) as $item) {
                $groupedPivotCodes[$item->product_id]['slugs'][] = $item->slugs_code;
            }
            foreach (Pivot_Room::all(['product_id', 'rooms_code']) as $item) {
                $groupedPivotCodes[$item->product_id]['rooms'][] = $item->rooms_code;
            }

            $rank = 1;
            $rankedRecommendations = [];

            foreach ($totalWeightPerProduct as $currentProductId => $totalWeight) {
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
                if (!empty($topMatches)) {
                    foreach ($topMatches as $recProductId => $data) {
                        $alreadyRecommended[] = $recProductId;
                        $rankedRecommendations[$rank][] = $recProductId;
                    }
                }
                $rank++;
            }

            $alreadyShown = []; 
            $finalRanking = []; 

            foreach ($rankedRecommendations as $rank => $products) {
                $newProducts = array_filter($products, fn($pid) => !in_array($pid, $alreadyShown));

                $finalRanking[$rank] = $newProducts; 

                foreach ($newProducts as $pid) {
                    $alreadyShown[] = $pid;
                }
            }

            $excludedProductIds = $alreadyShown;
            $remainingProducts = Product::whereNotIn('product_id', $excludedProductIds)->get();

            $finalOrderedProducts = [];

            ksort($finalRanking); 

            foreach ($finalRanking as $rank => $products) {
                foreach ($products as $productId) {
                    $finalOrderedProducts[] = $productId;
                }
            }

            if ($remainingProducts->isNotEmpty()) {
                foreach ($remainingProducts as $product) {
                    $finalOrderedProducts[] = $product->product_id;
                }
            }

            // // Optional: Display final array order
            // echo '<b>Final Ordered Product IDs:</b><br><br>';
            // foreach ($finalOrderedProducts as $index => $productId) {
            //     echo $index + 1 . '. ' . $productId . '<br><br>';
            // }

            // Share the variables with the view
            $view->with('finalRanking', $finalRanking);
            $view->with('remainingProducts', $remainingProducts);
        });
        Route::middleware('web') // or 'api'
        ->group(base_path('routes/admin.php'));
        Route::middleware('web') // or 'api'
        ->group(base_path('routes/client.php'));
        Route::middleware('web') // or 'api'
        ->group(base_path('routes/AR.php'));
    if (request()->header('x-forwarded-proto') === 'https') {
        URL::forceScheme('https');
    }
    //     parent::boot();

    // $this->routes(function () {
    //     Route::middleware('web')
    //         ->group(base_path('routes/web.php'));

    //     Route::middleware('web')
    //         ->group(base_path('routes/client.php')); // this must be added
    // });
    }
}
