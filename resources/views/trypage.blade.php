@php
    use App\Models\UserEvent;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Auth;

    // ─── Cosine similarity helper ──────────────────────────────────────
    if (!function_exists('cosine_similarity')) {
        function cosine_similarity(array $a, array $b): float
        {
            $keys = array_unique(array_merge(array_keys($a), array_keys($b)));
            $dot = $nA = $nB = 0.0;
            foreach ($keys as $k) {
                $va = $a[$k] ?? 0;
                $vb = $b[$k] ?? 0;
                $dot += $va * $vb;
                $nA += $va * $va;
                $nB += $vb * $vb;
            }
            return $nA == 0 || $nB == 0 ? 0.0 : $dot / (sqrt($nA) * sqrt($nB));
        }
    }

    // ─── 0. Identify current user or guest ───────────────────────────
    $isLoggedIn = Auth::check();
    $currentId = $isLoggedIn ? Auth::user()->getAttributes()['user_id'] : request()->cookie('guest_user_id');
    $typeLabel = $isLoggedIn ? 'User' : 'Guest';
    $idColumn = $isLoggedIn ? 'user_id' : 'guest_user_id';

    if (!$currentId) {
        echo "No identifier → fallback to popular items\n";
        return;
    }
    echo "Step 0: Current {$typeLabel} ID = {$currentId}\n\n";

    // ─── 1. Build raw scores ─────────────────────────────────────────
    $rawScores = [];

    // A. UserEvent (only source of data)
    $eventScores = UserEvent::select($idColumn, 'product_id', 'action', 'weight')->get();
    echo "Step 1A: UserEvent data:\n";
    foreach ($eventScores as $event) {
        $uid = (string) $event->$idColumn;
        $pid = (string) $event->product_id;
        $weight = $event->weight ?? 0;

        // Extra weight for preference actions
        if (
            in_array($event->action, [
                'add-to-favorite',
                'add-to-wishlist',
                'add-to-cart',
                'starred',
                'like',
                'filter',
                'search',
                'recently-viewed-items',
                'theme-choice',
            ])
        ) {
            $weight += 3; // boost for positive preference actions
        } elseif ($event->action === 'dislike') {
            $weight -= 3; // negative boost for dislike
        } elseif (
            in_array($event->action, [
                'clicked',
                'view',
                'share',
                'review',
                'time-spent-on-page',
                'scroll-depth',
                'abandoned-cart',
                'session-duration',
                'number-of-sessions',
            ])
        ) {
            $weight += 1; // lower boost for analytics
        } // no boost for essential like login/session

        $rawScores[$uid][$pid] = ($rawScores[$uid][$pid] ?? 0) + $weight;
        echo "- User {$uid} → Product {$pid} (action: {$event->action}, weight: {$weight})\n";
    }
    echo "\n";

    // ─── 2. Print interacted products per user ───────────────────────
    echo "Step 2: Interacted products per user:\n";
    foreach ($rawScores as $uid => $products) {
        echo "User {$uid} interacted with " . count($products) . " products:\n";
        foreach ($products as $pid => $score) {
            echo "   - Product {$pid} (total score: {$score})\n";
        }
        echo "\n";
    }

    // ─── 3. Current user's interactions ──────────────────────────────
$myRaw = $rawScores[$currentId] ?? [];
$myProducts = array_keys($myRaw);
echo "Step 3: Current {$typeLabel} interactions:\n";
if (empty($myProducts)) {
    echo "→ No interactions recorded.\n\n";
} else {
    foreach ($myProducts as $i => $pid) {
        echo sprintf("%2d. Product %s   (score: %.1f)\n", $i + 1, $pid, $myRaw[$pid]);
    }
}
echo "\n";

// Compute user means (μu) for mean-centering
// Why mean-centering is required: It normalizes for user bias (e.g., some users interact more positively overall),
// allowing similarity to focus on relative preferences rather than absolute magnitudes, improving recommendation quality.
$userMeans = [];
foreach ($rawScores as $uid => $scores) {
    if (empty($scores)) {
        continue;
    }
    $userMeans[$uid] = array_sum($scores) / count($scores);
    echo "- User {$uid} mean score: {$userMeans[$uid]}\n";
}
$myMean = $userMeans[$currentId] ?? 0;
echo "\n";

// ─── 4. Create mean-centered vectors for similarity, with signed damping ────────
// We center first, then apply signed damping to handle magnitude while preserving signs.
$centeredScores = [];
foreach ($rawScores as $uid => $scores) {
    if (count($scores) < 1) {
        continue; // skip users with no interactions
    }
    $mean = $userMeans[$uid] ?? 0;
    foreach ($scores as $pid => $val) {
        $centered = $val - $mean;
        // Apply signed damping: preserves negative values, reduces extreme magnitudes
        $centeredScores[$uid][$pid] = ($centered < 0 ? -1 : 1) * log(1 + abs($centered));
    }
}
$myCentered = $centeredScores[$currentId] ?? [];
echo "Step 4: Mean-centered and damped vectors for current user:\n";
foreach ($myCentered as $pid => $val) {
    echo "- Product {$pid} centered damped score: {$val}\n";
}
echo "\n";

// Step 5: Compute similarity (relax thresholds for small datasets)
// Use signed cosine similarity on mean-centered vectors.
// Why signed similarity improves quality: It allows modeling opposition (negative similarity),
// so users with conflicting preferences (e.g., one likes what another dislikes) are treated as dissimilar,
// enabling better differentiation and potentially anti-recommendations if needed.
$similarity = [];
$simThreshold = 0.01; // lowered from 0.05
$minOverlap = 2; // lowered from 3 – your data has many 2-overlaps
echo "Step 5: Similarity with other users:\n";
foreach ($centeredScores as $otherId => $vec) {
    if ($otherId === $currentId) {
        continue;
    }
    $common = array_intersect(array_keys($myCentered), array_keys($vec));
    echo "- Potential neighbor {$otherId}: " . count($common) . " common products\n"; // added debug
    if (count($common) < $minOverlap) {
        continue;
    }

    $sim = cosine_similarity($myCentered, $vec);
    echo "- Calculated sim for {$otherId}: {$sim}\n"; // added debug
    if (abs($sim) > $simThreshold) {
        // Consider magnitude for neighbor selection
        $similarity[$otherId] = $sim;
    }
}
arsort($similarity); // Sort by similarity descending (positive first)
$k = $isLoggedIn ? 12 : 8;
$neighbors = array_slice($similarity, 0, $k, true);
echo "\nStep 5B: Top neighbors:\n";
foreach ($neighbors as $nid => $score) {
    echo "- Neighbor {$nid} with similarity {$score}\n";
}
echo "\n";

// Step 6: Predict unseen (add debug for each potential product)
// Use mean-centered prediction formula:
// r̂(u,i) = μu + [Σ sim(u,v) * (r(v,i) - μv)] / Σ |sim(u,v)|
// Why denominator uses absolute similarity: To normalize weights without flipping signs from negative similarities,
// ensuring the prediction aggregates deviations correctly while allowing negative sim to pull in the opposite direction.
$predictions = [];
echo "Step 6: Predictions for unseen products:\n";
if (empty($neighbors)) {
    echo "→ No qualifying neighbors found. Check overlaps/thresholds.\n";
} else {
    // Collect all potential unseen products from neighbors
    $candidateProducts = [];
    foreach ($neighbors as $neighborId => $simScore) {
        foreach ($rawScores[$neighborId] ?? [] as $pid => $rawVal) {
            if (!isset($myRaw[$pid])) {
                $candidateProducts[$pid] = true;
            }
        }
    }

    foreach (array_keys($candidateProducts) as $pid) {
        $num = 0.0;
        $den = 0.0;
        foreach ($neighbors as $neighborId => $simScore) {
            if (isset($rawScores[$neighborId][$pid])) {
                $vMean = $userMeans[$neighborId] ?? 0;
                $dev = $rawScores[$neighborId][$pid] - $vMean;
                $num += $simScore * $dev;
                $den += abs($simScore);
                echo "- For Product {$pid}, Neighbor {$neighborId}: sim {$simScore} * dev {$dev} (denom + " .
                    abs($simScore) .
                    ")\n";
            }
        }
        if ($den > 0) {
            $pred = $myMean + $num / $den;
            $predictions[$pid] = $pred;
            echo "- Final prediction for {$pid}: {$myMean} + ({$num} / {$den}) = {$pred}\n";
        }
    }
}
arsort($predictions);

// Step 7: Top recommended products (add fallback if empty)
echo "\nStep 7: Top recommended products:\n";
if (empty($predictions)) {
    echo "→ No new products could be predicted. Falling back to popular items.\n";
    // Add fallback logic here, e.g., top products by total events
    $popular = UserEvent::select('product_id', DB::raw('SUM(weight) as total_weight'))
        ->groupBy('product_id')
        ->orderByDesc('total_weight')
            ->limit(12)
            ->get();
        foreach ($popular as $i => $item) {
            echo sprintf(
                "%2d. Popular Product %s (total score: %.1f)\n",
                $i + 1,
                $item->product_id,
                $item->total_weight,
            );
        }
    } else {
        $rank = 1;
        foreach ($predictions as $pid => $score) {
            echo sprintf("%2d. Product %s (predicted score: %.3f)\n", $rank++, $pid, $score);
            if ($rank > 12) {
                break;
            }
        }
    }
@endphp
