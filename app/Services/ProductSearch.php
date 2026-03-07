<?php

namespace App\Services;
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
use App\Models\UserEvent;
use App\Models\Product;
class ProductSearch
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function search (string $searchQuery){
        $allProducts = [];
                $words = explode(' ', $searchQuery);

        // product
        $matchingProducts = Product::query()
            ->where(function ($q) use ($words) {
                foreach ($words as $word) {
                    $q->orWhere('name', 'LIKE', "%{$word}%")->orWhere('description', 'LIKE', "%{$word}%");
                }
            })
            ->get(['product_id']);

        foreach ($matchingProducts as $product) {
            $allProducts[] = $product->product_id;
        }
        // materials
        $MatchingMaterials = Products_Material::query()
            ->where(function ($M) use ($words) {
                foreach ($words as $word) {
                    $M->orWhere('name', 'LIKE', "%{$word}%");
                }
            })
            ->get(['id', 'name']);

        foreach ($MatchingMaterials as $material) {
            $materialWords = preg_split('/[-_]/', $material->name);

            $matches = array_intersect(array_map('strtolower', $words), array_map('strtolower', $materialWords));
            if (!empty($matches)) {
                $productIds = Pivot_Material::where('materials_code', $material->id)->pluck('product_id')->toArray();
                $allProducts = array_merge($allProducts, $productIds);
            }
        }
        // color
        $MatchingColors = Products_Color::query()
            ->where(function ($C) use ($words) {
                foreach ($words as $word) {
                    $C->orWhere('name', 'LIKE', "%{$word}%");
                }
            })
            ->get(['id', 'name']);

        foreach ($MatchingColors as $color) {
            $colorWords = preg_split('/[-_]/', $color->name);

            $matches = array_intersect(array_map('strtolower', $words), array_map('strtolower', $colorWords));

            if (!empty($matches)) {
                $productIds = Pivot_Color::where('colors_code', $color->id)->pluck('product_id')->toArray();
                $allProducts = array_merge($allProducts, $productIds);
            }
        }
        // type
        $MatchingTypes = Products_Type::query()
            ->where(function ($T) use ($words) {
                foreach ($words as $word) {
                    $T->orWhere('name', 'LIKE', "%{$word}%");
                }
            })
            ->get(['id', 'name']);

        foreach ($MatchingTypes as $type) {
            $typeWords = preg_split('/[-_]/', $type->name);
            $matches = array_intersect(array_map('strtolower', $words), array_map('strtolower', $typeWords));

            if (!empty($matches)) {
                $productIds = Pivot_Type::where('types_code', $type->id)->pluck('product_id')->toArray();
                $allProducts = array_merge($allProducts, $productIds);
            }
        }
        // slugs
        $MatchingSlugs = Products_Slug::query()
            ->where(function ($S) use ($words) {
                foreach ($words as $word) {
                    $S->orWhere('name', 'LIKE', "%{$word}%");
                }
            })
            ->get(['id', 'name']);

        foreach ($MatchingSlugs as $slug) {
            $slugWords = preg_split('/[-_]/', $slug->name);

            $matches = array_intersect(array_map('strtolower', $words), array_map('strtolower', $slugWords));

            if (!empty($matches)) {
                $productIds = Pivot_Slug::where('slugs_code', $slug->id)->pluck('product_id')->toArray();
                $allProducts = array_merge($allProducts, $productIds);
            }
        }
        // room
        $MatchingRooms = Products_Room::query()
            ->where(function ($R) use ($words) {
                foreach ($words as $word) {
                    $R->orWhere('name', 'LIKE', "%{$word}%");
                }
            })
            ->get(['id', 'name']);

        foreach ($MatchingRooms as $room) {
            $roomWords = preg_split('/[-_]/', $room->name);

            $matches = array_intersect(array_map('strtolower', $words), array_map('strtolower', $roomWords));

            if (!empty($matches)) {
                $productIds = Pivot_Room::where('rooms_code', $room->id)->pluck('product_id')->toArray();
                $allProducts = array_merge($allProducts, $productIds);
            }
        }

        $allProducts = array_values(array_unique($allProducts));

                return $allProducts;
    }
}
