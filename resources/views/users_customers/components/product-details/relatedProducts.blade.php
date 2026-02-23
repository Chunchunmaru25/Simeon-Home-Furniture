@php
    use App\Models\Product;
    use App\Models\Category\Pivot\Pivot_Color;
    use App\Models\Category\Pivot\Pivot_Material;
    use App\Models\Category\Pivot\Pivot_Type;
    use App\Models\Category\Pivot\Pivot_Slug;
    use App\Models\Category\Pivot\Pivot_Room;
    $minimumThreshold = 7;
    $topN = 8;

    $currentProductId = request('product_id');
    if (!$currentProductId) {
        abort(404, 'Product ID not provided');
    }

    $currentProduct = Product::find($currentProductId);
    if (!$currentProduct) {
        abort(404, 'Product not found');
    }

    $currentAttributes = [
        'colors_code' => Pivot_Color::where('product_id', $currentProductId)->pluck('colors_code')->toArray(),
        'materials_code' => Pivot_Material::where('product_id', $currentProductId)->pluck('materials_code')->toArray(),
        'types_code' => Pivot_Type::where('product_id', $currentProductId)->pluck('types_code')->toArray(),
        'slugs_code' => Pivot_Slug::where('product_id', $currentProductId)->pluck('slugs_code')->toArray(),
        'rooms_code' => Pivot_Room::where('product_id', $currentProductId)->pluck('rooms_code')->toArray(),
    ];

    $otherProducts = Product::where('product_id', '!=', $currentProductId)->get();
    $relatedProducts = [];

    foreach ($otherProducts as $otherProduct) {
        $otherId = $otherProduct->product_id;

        $otherAttributes = [
            'colors_code' => Pivot_Color::where('product_id', $otherId)->pluck('colors_code')->toArray(),
            'materials_code' => Pivot_Material::where('product_id', $otherId)->pluck('materials_code')->toArray(),
            'types_code' => Pivot_Type::where('product_id', $otherId)->pluck('types_code')->toArray(),
            'slugs_code' => Pivot_Slug::where('product_id', $otherId)->pluck('slugs_code')->toArray(),
            'rooms_code' => Pivot_Room::where('product_id', $otherId)->pluck('rooms_code')->toArray(),
        ];

        $matchedAttributes = [];
        $totalPoints = 0;
        foreach ($currentAttributes as $attr => $currentCodes) {
            $matches = array_values(array_intersect($currentCodes, $otherAttributes[$attr]));
            if (!empty($matches)) {
                $matchedAttributes[$attr] = $matches;
                $totalPoints += count($matches);
            }
        }

        if ($totalPoints >= $minimumThreshold) {
            $relatedProducts[] = [
                'product_id' => $otherId,
                'name' => $otherProduct->name,
                'matched_attributes' => $matchedAttributes,
                'total_points' => $totalPoints,
            ];
        }
    }

    usort($relatedProducts, fn($a, $b) => $b['total_points'] <=> $a['total_points']);

    $topRelatedProducts = array_slice($relatedProducts, 0, $topN);

@endphp
@foreach ($topRelatedProducts as $rank => $prod)
    @php
        $pid = $prod['product_id'];
        $decryptedPid = Crypt::decryptString($pid);

        $thumnailpath = 'product_list/' . $decryptedPid . '/' . 'thumbnail';
        $thumbnails = collect(Storage::disk('public')->files($thumnailpath))
            ->filter(fn($file) => preg_match('/\.(jpg|jpeg|png|webp)$/i', $file))
            ->values()
            ->first();
        $thumbnailUrl = $thumbnails ? Storage::url($thumbnails) : null;

        $user_id = Auth::user();

        $productDetails = App\Models\Product::where('product_id', $pid)->first();
        $inventoryDetails = App\Models\Inventory::where('product_id', $pid)->first();
        $Discount = App\Models\Discount::where('product_id', $pid)->first();

        $HasModel = true;
        if ($productDetails->HasModel <= 0 || $productDetails->HasModel === null) {
            $HasModel = false;
        } else {
            $HasModel = true;
        }

        $hasdiscount = true;
        if ($Discount->discount_value <= 0 || $Discount->discount_value === null) {
            $hasdiscount = false;
            $totalPrice = $Discount->price;
        } else {
            $hasdiscount = true;
            $totalPrice =
                $Discount && !is_null($Discount->discount_value)
                    ? $inventoryDetails->price - $inventoryDetails->price * ($Discount->discount_value / 100)
                    : null;
        }

        if (!$productDetails || $productDetails->display == 0) {
            continue;
        }

        $Modelfolder = 'product_list/' . $decryptedPid . '/Model/';
        $existModelFolder = Storage::disk('public')->exists($Modelfolder);
        if (!$existModelFolder) {
            dd('Model Folder does not exist', $Modelfolder);
        }
        $ModelFile = collect(Storage::disk('public')->files($Modelfolder))
            ->filter(fn($file) => preg_match('/\.(glb)$/i', $file))
            ->first();

        $ModelFileUrl = asset('storage/' . $ModelFile);
    @endphp
    @if ($topRelatedProducts)
        <section class="related spad">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <h3 class="related-title">Related Product</h3>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-sm-6">
                        <div class="product__item">
                            <div class="product__item__pic set-bg"
                                data-setbg="{{ $thumbnailUrl ?? asset('images/default/noimage.avif') }}">
                                @if ($hasdiscount)
                                    <span class="label">{{ $Discount->discount_value }}% Off</span>
                                @endif
                                <ul class="product__hover">
                                    <li class="track-behavior" data-product="{{ $pid }}" data-action="click"><a
                                            href="{{ route('shop.details', ['product_id' => $pid]) }}"><img
                                                src="{{ asset('images/svg/view.svg') }}"
                                                alt=""><span>Details</span></a>
                                    </li>
                                    @if ($HasModel)
                                        <li class="track-behavior" data-product="{{ $pid }}"
                                            data-action="click"><a
                                                href="{{ route('shop.detailsAR', ['product_id' => $pid]) }}"><img
                                                    src="{{ asset('images/svg/ar-symbol-svgrepo-com.svg') }}"
                                                    alt=""><span>AR</span></a>
                                        </li>
                                    @else
                                        <li class="track-behavior" data-product="{{ $pid }}"
                                            data-action="click"><a
                                                href="{{ route('shop.details', ['product_id' => $pid]) }}"><img
                                                    src="{{ asset('images/svg/no-Ar.svg') }}"
                                                    alt=""><span>AR</span></a>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                            <div class="product__item__text">
                                <h6>{{ $productDetails->name }}</h6>
                                <a href="{{ route('shop.details', ['product_id' => $pid]) }}" class="add-cart">View
                                    Product</a>
                                <div class="rating">
                                    <i class="fa fa-star-o"></i>
                                    <i class="fa fa-star-o"></i>
                                    <i class="fa fa-star-o"></i>
                                    <i class="fa fa-star-o"></i>
                                    <i class="fa fa-star-o"></i>
                                </div>
                                @if ($hasdiscount)
                                    <div style="display: flex; justify-content: column; gap: 20px;">
                                        <h5>&#8369;{{ number_format($totalPrice ?? '0.00') }}</h5>
                                        <h5
                                            style="color:red; text-decoration: line-through; font-weight: lighter; font-size: smaller;">
                                            &#8369;{{ number_format($inventoryDetails->price ?? '0.00') }}</h5>
                                    </div>
                                @else
                                    <h5>&#8369;{{ number_format($inventoryDetails->price ?? '0.00') }}</h5>
                                @endif
                                {{-- <div class="product__color__select">
                            <label for="pc-4"><input type="radio" id="pc-4"></label>
                            <label class="active black" for="pc-5"><input type="radio" id="pc-5"></label>
                            <label class="grey" for="pc-6"><input type="radio" id="pc-6"></label>
                        </div> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @else
        <p>No related products found.</p>
    @endif
@endforeach
