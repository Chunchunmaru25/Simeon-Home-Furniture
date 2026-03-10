<?php

namespace App\Services;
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
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Category\Pivot\Pivot_Color;
use App\Models\Category\Pivot\Pivot_Material;
use App\Models\Category\Pivot\Pivot_Type;
use App\Models\Category\Pivot\Pivot_Slug;
use App\Models\Category\Pivot\Pivot_Room;

class RecommendationService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function recommendation(){
               // ─── Pearson Correlation ────────────────────────────────
        $allProducts = [];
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

                return $finalRecommendations ?: [];
            }
        }
    }
    public function ContentBased(){
            if (Auth::check()) {
        $user = Auth::user();
        $user_id = $user->getAttributes()['user_id'];
        $userType = 'logged_in';
    } else {
        $user_id = request()->cookie('guest_user_id');
        $userType = 'guest';
    }

    $events = UserEvent::query()
        ->where($userType === 'logged_in' ? 'user_id' : 'guest_user_id', $user_id)
        ->get(['product_id', 'weight', 'action'])
        ->toArray();

    $productsRaw = UserEvent::query()
        ->select('product_id', 'category', DB::raw('SUM(weight) as total_weight'))
        ->groupBy('product_id', 'category')
        ->get()
        ->toArray();

    $categories = array_unique(array_column($productsRaw, 'category'));
    sort($categories);
    $numCategories = count($categories);
    $catIndexMap = array_flip($categories);

    $allWeights = array_column($productsRaw, 'total_weight');
    $maxWeight = max($allWeights) ?: 1;
    $products = [];
    foreach ($productsRaw as $prod) {
        $oneHot = array_fill(0, $numCategories, 0.0);
        $catIdx = $catIndexMap[$prod['category']];
        $oneHot[$catIdx] = 1.0;

        $normalizedWeight = (float) $prod['total_weight'] / $maxWeight;
        $vector = array_merge($oneHot, [$normalizedWeight]);

        $products[$prod['product_id']] = $vector;
    }

    function cosine_similarity(array $vecA, array $vecB): float
    {
        if (count($vecA) !== count($vecB)) {
            return 0.0;
        }

        $dot = 0.0;
        $normA = 0.0;
        $normB = 0.0;

        foreach ($vecA as $i => $valA) {
            $valB = $vecB[$i];
            $dot += $valA * $valB;
            $normA += $valA ** 2;
            $normB += $valB ** 2;
        }

        $normA = sqrt($normA);
        $normB = sqrt($normB);

        return $normA > 0 && $normB > 0 ? $dot / ($normA * $normB) : 0.0;
    }

    $userVector = array_fill(0, $numCategories + 1, 0.0);
    $totalUserWeight = 0.0;
    $userProducts = [];

    foreach ($events as $event) {
        $productId = $event['product_id'];
        $eventWeight = (float) $event['weight'];

        if (!isset($products[$productId])) {
            continue;
        }

        $userProducts[] = $productId;

        foreach ($products[$productId] as $i => $component) {
            $userVector[$i] += $component * $eventWeight;
        }

        $totalUserWeight += $eventWeight;
    }

    if ($totalUserWeight > 0) {
        foreach ($userVector as $i => $val) {
            $userVector[$i] /= $totalUserWeight;
        }
    } else {
        $finalRecommendations = [];
        return $finalRecommendations;
    }

    $recommendations = [];
    $SIMILARITY_THRESHOLD = 0.5;

    foreach ($products as $productId => $productVec) {
        if (in_array($productId, $userProducts)) {
            continue;
        }

        $sim = cosine_similarity($productVec, $userVector);

        if ($sim >= $SIMILARITY_THRESHOLD) {
            $recommendations[$productId] = $sim;
        }
    }
    arsort($recommendations);
    $ContentRecommendations = array_slice($recommendations, 0, 10, true);

    return $ContentRecommendations ?: [];
    }
}
