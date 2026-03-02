@php
    use App\Models\UserEvent;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Auth;

    // =========================================================================
    // USER-BASED COLLABORATIVE FILTERING (UBCF)
    // Pearson Correlation Similarity + Mean-Centered Prediction
    // =========================================================================

    // ─── Pearson Correlation ─────────────────────────────────────────────────
    if (!function_exists('pearson_correlation')) {
        function pearson_correlation(array $ratingsA, array $ratingsB): float
        {
            $commonItems = array_intersect(array_keys($ratingsA), array_keys($ratingsB));

            if (count($commonItems) < 2) {
                return 0.0;
            }

            $rA = [];
            $rB = [];

            foreach ($commonItems as $item) {
                $rA[] = $ratingsA[$item];
                $rB[] = $ratingsB[$item];
            }

            $n = count($rA);

            $meanA = array_sum($rA) / $n;
            $meanB = array_sum($rB) / $n;

            $numerator = 0.0;
            $denomA = 0.0;
            $denomB = 0.0;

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

    $typeLabel = $isLoggedIn ? 'User' : 'Guest';
    $idColumn = $isLoggedIn ? 'user_id' : 'guest_user_id';

    if (!$currentId) {
        echo "No identifier found → stopping recommendation.\n";
        return;
    }

    echo "========================================================\n";
    echo " USER-BASED COLLABORATIVE FILTERING (Pearson Correlation)\n";
    echo " Rating Source: SUM(weight) per user-product from UserEvent\n";
    echo "========================================================\n\n";

    echo "Step 0: Current {$typeLabel} ID = {$currentId}\n\n";

    echo '<br><br><br>';

    // =========================================================================
    // STEP 1: Build Rating Matrix
    // =========================================================================
    $ratingMatrix = [];

    $rows = UserEvent::select($idColumn, 'product_id', DB::raw('SUM(weight) as total_weight'))
        ->whereNotNull('product_id')
        ->whereNotNull($idColumn)
        ->groupBy($idColumn, 'product_id')
        ->get();

    echo "Step 1: Building Rating Matrix...\n";
    echo str_repeat('-', 56) . "\n";

    echo '<br><br><br>';

    foreach ($rows as $row) {
        $uid = (string) $row->$idColumn;
        $pid = (string) $row->product_id;
        $rating = (float) $row->total_weight;

        if ($rating <= 0) {
            echo "  - User {$uid} → Product {$pid} | score: {$rating} (skipped)\n";
            continue;
        }

        $ratingMatrix[$uid][$pid] = $rating;

        echo "  - User {$uid} → Product {$pid} | score: {$rating}\n";
    }

    echo "\n<br><br><br>";

    // =========================================================================
    // STEP 2: Rating Matrix Summary
    // =========================================================================
    echo "Step 2: Rating Matrix Summary:\n";

    foreach ($ratingMatrix as $uid => $products) {
        $parts = [];

        foreach ($products as $pid => $rating) {
            $parts[] = "P{$pid}=" . number_format($rating, 1);
        }

        echo "  User {$uid}: " . implode(', ', $parts) . "\n";
    }

    echo "\n<br><br><br>";

    // =========================================================================
    // STEP 3: Current user's ratings
// =========================================================================
$myRatings = $ratingMatrix[$currentId] ?? [];

if (empty($myRatings)) {
    echo "Step 3: No interactions found → stopping recommendation.\n";
    return;
}

echo "Step 3: Current {$typeLabel} ratings:\n";

foreach ($myRatings as $pid => $rating) {
    echo "  Product {$pid} → {$rating}\n";
}

echo "\n<br><br><br>";

// =========================================================================
// STEP 4: Current user mean
// =========================================================================
$myMean = array_sum($myRatings) / count($myRatings);

echo "Step 4: Mean score = {$myMean}\n";

echo '<br><br><br>';

// =========================================================================
// STEP 5: Similarity computation
// =========================================================================
echo "Step 5: Computing similarities...\n";

$similarity = [];

foreach ($ratingMatrix as $otherId => $otherRatings) {
    if ($otherId === $currentId) {
        continue;
    }

    $common = array_intersect(array_keys($myRatings), array_keys($otherRatings));

    if (count($common) < 2) {
        echo "  User {$otherId} skipped (not enough common items)\n";
        continue;
    }

    $sim = pearson_correlation($myRatings, $otherRatings);

    echo "  sim({$currentId}, {$otherId}) = {$sim}\n";

    if ($sim > 0) {
        $similarity[$otherId] = $sim;
    }
}

echo "\n<br><br><br>";

// =========================================================================
// STEP 6: Select neighbors
// =========================================================================
arsort($similarity);

$k = $isLoggedIn ? 10 : 5;

$neighbors = array_slice($similarity, 0, $k, true);

if (empty($neighbors)) {
    echo "Step 6: No neighbors found → stopping recommendation.\n";
    return;
}

echo "Step 6: Neighbors:\n";

foreach ($neighbors as $nid => $sim) {
    echo "  User {$nid} sim={$sim}\n";
}

echo '<br><br><br>';

// =========================================================================
// STEP 7: Predictions
// =========================================================================
echo "Step 7: Predicting products...\n";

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
    $num = 0;
    $den = 0;

    echo "\nPredicting Product {$pid}\n";

    foreach ($neighbors as $nid => $sim) {
        if (!isset($ratingMatrix[$nid][$pid])) {
            continue;
        }

        $rv = $ratingMatrix[$nid][$pid];
        $meanv = $neighborMeans[$nid];
        $dev = $rv - $meanv;

        $num += $sim * $dev;
        $den += abs($sim);

        echo "  Neighbor {$nid} contribution: " . $sim * $dev . "\n";
    }

    if ($den > 0) {
        $pred = $myMean + $num / $den;

        $predictions[$pid] = $pred;

        echo "  Predicted score = {$pred}\n";
    }
}

echo '<br><br><br>';

// =========================================================================
// STEP 8: Final Recommendations
// =========================================================================
arsort($predictions);

if (empty($predictions)) {
    echo "Step 8: No predictions available → stopping recommendation.\n";
    return;
}

echo "Step 8: Final Recommendations\n";

$rank = 1;

foreach ($predictions as $pid => $score) {
    echo "{$rank}. Product {$pid} score={$score}\n";

    $rank++;

    if ($rank > 10) {
        break;
    }
}

echo '<br><br><br>';

    echo "Recommendation process completed successfully.\n";

@endphp
