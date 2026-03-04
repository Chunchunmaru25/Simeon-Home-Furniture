<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\rc;
use Illuminate\Http\Request;
use App\Models\UserEvent;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Wishlist;
use App\Services\MailerService;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Services\ProductRecommendationService;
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
class ShopController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
    {
        // ─── Pearson Correlation ────────────────────────────────
        if (!function_exists('pearson_correlation')) {
            function pearson_correlation(array $ratingsA, array $ratingsB): float
            {
                $commonItems = array_intersect(array_keys($ratingsA), array_keys($ratingsB));
                if (count($commonItems) < 2) return 0.0;

                $rA = $rB = [];
                foreach ($commonItems as $item) {
                    $rA[] = $ratingsA[$item];
                    $rB[] = $ratingsB[$item];
                }

                $n = count($rA);
                $meanA = array_sum($rA) / $n;
                $meanB = array_sum($rB) / $n;

                $numerator = $denomA = $denomB = 0.0;
                for ($i = 0; $i < $n; $i++) {
                    $devA = $rA[$i] - $meanA;
                    $devB = $rB[$i] - $meanB;
                    $numerator += $devA * $devB;
                    $denomA += $devA * $devA;
                    $denomB += $devB * $devB;
                }

                $denominator = sqrt($denomA) * sqrt($denomB);
                return $denominator == 0 ? 0.0 : $numerator / $denominator;
            }
        }

        // =========================================================================
        // STEP 0: Identify current user
        // =========================================================================
        $isLoggedIn = Auth::check();
        $currentId = $isLoggedIn
            ? (string) Auth::user()->getAttributes()['user_id']
            : (string) request()->cookie('guest_user_id');
        $idColumn = $isLoggedIn ? 'user_id' : 'guest_user_id';

        if (!$currentId) {
            $finalRecommendations = [];
            $finalRanking = [];
            $remainingProducts = [];
            return view('users_customers.navigations.shop', compact('finalRecommendations', 'finalRanking', 'remainingProducts'));
        }

        // =========================================================================
        // STEP 1: Build Rating Matrix for UBCF
        // =========================================================================
        $ratingMatrix = [];
        $rows = UserEvent::select($idColumn, 'product_id', DB::raw('SUM(weight) as total_weight'))
            ->whereNotNull('product_id')
            ->whereNotNull($idColumn)
            ->groupBy($idColumn, 'product_id')
            ->get();

        foreach ($rows as $row) {
            $uid = (string) $row->$idColumn;
            $pid = (string) $row->product_id;
            $rating = (float) $row->total_weight;
            if ($rating <= 0) continue;
            $ratingMatrix[$uid][$pid] = $rating;
        }

        // =========================================================================
        // STEP 3: Current user's ratings
        // =========================================================================
        $myRatings = $ratingMatrix[$currentId] ?? [];
        if (empty($myRatings)) {
            $finalRecommendations = [];
        } else {
            // =========================================================================
            // STEP 4: Current user mean
            // =========================================================================
            $myMean = array_sum($myRatings) / count($myRatings);

            // =========================================================================
            // STEP 5: Similarity computation
            // =========================================================================
            $similarity = [];
            foreach ($ratingMatrix as $otherId => $otherRatings) {
                if ($otherId === $currentId) continue;
                $common = array_intersect(array_keys($myRatings), array_keys($otherRatings));
                if (count($common) < 2) continue;
                $sim = pearson_correlation($myRatings, $otherRatings);
                if ($sim > 0) $similarity[$otherId] = $sim;
            }

            // =========================================================================
            // STEP 6: Select neighbors
            // =========================================================================
            arsort($similarity);
            $k = $isLoggedIn ? 10 : 5;
            $neighbors = array_slice($similarity, 0, $k, true);
            if (empty($neighbors)) {
                $finalRecommendations = [];
            } else {
                // =========================================================================
                // STEP 7: Predictions
                // =========================================================================
                $neighborMeans = [];
                foreach ($neighbors as $nid => $sim) {
                    $r = $ratingMatrix[$nid];
                    $neighborMeans[$nid] = array_sum($r) / count($r);
                }

                $candidateProducts = [];
                foreach ($neighbors as $nid => $sim) {
                    foreach ($ratingMatrix[$nid] as $pid => $rating) {
                        if (!isset($myRatings[$pid])) {
                            $candidateProducts[$pid] = true;
                        }
                    }
                }

                $predictions = [];
                foreach (array_keys($candidateProducts) as $pid) {
                    $num = $den = 0;
                    foreach ($neighbors as $nid => $sim) {
                        if (!isset($ratingMatrix[$nid][$pid])) continue;
                        $rv = $ratingMatrix[$nid][$pid];
                        $meanv = $neighborMeans[$nid];
                        $dev = $rv - $meanv;
                        $num += $sim * $dev;
                        $den += abs($sim);
                    }
                    if ($den > 0) {
                        $predictions[$pid] = $myMean + $num / $den;
                    }
                }

                // =========================================================================
                // STEP 8: Final Recommendations (top 10)
                // =========================================================================
                arsort($predictions);
                $finalRecommendations = array_slice($predictions, 0, 10, true);

                if (empty($finalRecommendations)) {
                    $finalRecommendations = [];
                }
            }
        }

        // =========================================================================
        // Content-Based Logic
        // =========================================================================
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

        // =========================================================================
        // Merge exclusions for remaining (CF + Content-Based)
        // =========================================================================
        $ubcfPids = array_keys($finalRecommendations ?? []);
        $excludedProductIds = array_unique(array_merge($ubcfPids, $alreadyShown));

        // =========================================================================
        // Remaining Products (not in CF or Content-Based recs)
        // If no recs from CF or Content, use random order for all products
        // =========================================================================
        if (empty($finalRecommendations) && empty($finalRanking)) {
            $remainingProducts = Product::inRandomOrder()->get();
        } else {
            $remainingProducts = Product::whereNotIn('product_id', $excludedProductIds)->get();
        }

        return view('users_customers.navigations.shop', compact('finalRecommendations', 'finalRanking', 'remainingProducts'));
    }

    public function shopdetails()
    {
        return view('users_customers.navigations.shop-details');
    }

    public function shopdetailsAR (){
        return view ('users_customers.navigations.shop-details.shop-detailsAR');
    }

    public function shopcart(){
        return view('users_customers.navigations.shop-cart');
    }

    public function checkout()
    {
        return view('users_customers.navigations.shop-checkout');
    }

    public function wishlistAdd($productID)
    {
        $user = Auth::user();

        if (!$user) {
            abort(403);
        }

        $userId = $user->getRawOriginal('user_id');

        $exist = Wishlist::where('product_id', $productID)
                        ->where('user_id', $userId)
                        ->first();

        if ($exist) {
            return redirect()->back()->with('error', 'Product Already Exist');
        }

        $wishlist = Wishlist::create([
            'user_id'    => $userId,
            'product_id' => $productID,
        ]);

        if (!$wishlist) {
            return redirect()->back()->with('error', 'Wishlist Not Added');
        }

        return redirect()->back()->with('success', 'Wishlist Added');
    }
}
