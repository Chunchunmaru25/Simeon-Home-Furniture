<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Product Recommendations</title>
</head>

<body>
    @php
        $MAX_RECOMMENDATIONS = 100;
        $collected = [];
    @endphp

    <hr>
    <h2 style="margin-bottom:16px;">Step 11: Final Merged Product Order</h2>

    <ul style="padding-left:18px; margin:0;">
        {{-- Step 1: Add ranked recommendations (de-duplicated) --}}
        @foreach ($finalRanking as $rank => $productIds)
            @foreach ($productIds as $pid)
                @if (count($collected) >= $MAX_RECOMMENDATIONS)
                    @break(2) {{-- stop both loops if max reached --}}
                @endif

                @php
                    try {
                        $encryptedPid = $pid; // Replace with actual encryption if needed, e.g., Crypt::encryptString($pid)
                    } catch (\Exception $e) {
                        $encryptedPid = '[Invalid or undecryptable value]';
                    }

                    $collected[] = $encryptedPid; // store encrypted ID
                @endphp
                <li>{{ $encryptedPid }}</li>
            @endforeach
        @endforeach

        {{-- Step 2: Add products that were not included (bottom rank) --}}
        @if (!empty($remainingProducts))
            @foreach ($remainingProducts as $product)
                @if (count($collected) >= $MAX_RECOMMENDATIONS)
                    @break
                @endif

                @php
                    $pid = is_object($product) ? $product->product_id : $product;
                    $collected[] = $pid;
                @endphp
                <li>{{ $pid }}</li>
            @endforeach
        @endif
    </ul>
    <hr>
    <ul style="padding-left:18px; margin:0;">
        {{-- Step 1: Add ranked recommendations (de-duplicated) --}}
        @foreach ($finalRanking as $rank => $productIds)
            @foreach ($productIds as $pid)
                @if (count($collected) >= $MAX_RECOMMENDATIONS)
                    @break(2) {{-- stop both loops if max reached --}}
                @endif

                @php
                    try {
                        $encryptedPid = $pid; // Replace with actual encryption if needed, e.g., Crypt::encryptString($pid)
                        $decryptId = Crypt::decryptString($encryptedPid);
                    } catch (\Exception $e) {
                        $decryptId = '[Invalid or undecryptable value]';
                    }

                    $collected[] = $decryptId; // store encrypted ID
                @endphp
                <li>{{ $decryptId }}</li>
            @endforeach
        @endforeach

        {{-- Step 2: Add products that were not included (bottom rank) --}}
        @if (!empty($remainingProducts))
            @foreach ($remainingProducts as $product)
                @if (count($collected) >= $MAX_RECOMMENDATIONS)
                    @break
                @endif

                @php
                    $pid = is_object($product) ? $product->product_id : $product;
                    $collected[] = $pid;

                    try {
                        // Use decryptString for encrypted strings
                        $decryptedId = Crypt::decryptString($pid);
                    } catch (\Exception $e) {
                        $decryptedId = '[Invalid or undecryptable value]';
                    }
                @endphp
                <li>{{ $decryptedId }}</li>
            @endforeach
        @endif

    </ul>
</body>

</html>
