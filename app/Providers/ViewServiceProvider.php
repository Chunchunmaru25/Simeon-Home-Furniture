<?php

namespace App\Providers;
use Illuminate\Support\Facades\View;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\Category\Pivot\Pivot_Color;
use App\Models\Category\Pivot\Pivot_Material;
use App\Models\Category\Pivot\Pivot_Room;
use App\Models\Category\Pivot\Pivot_Slug;
use App\Models\Category\Pivot\Pivot_Type;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $view->with([
                // 'products'          => Product::all(),
                // 'inventories'       => Inventory::all(),
                // 'pivots_colors'     => Pivot_Color::all(),
                // 'pivots_materials'  => Pivot_Material::all(),
                // 'pivots_rooms'      => Pivot_Room::all(),
                // 'pivots_slugs'      => Pivot_Slug::all(),
                // 'pivots_types'      => Pivot_Type::all(),
            ]);
        });
    }
}
