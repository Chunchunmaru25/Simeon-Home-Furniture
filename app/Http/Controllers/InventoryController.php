<?php

namespace App\Http\Controllers;

use App\Models\inventory;
use App\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class InventoryController extends Controller
{
   public function  inventory (){
        return view ('users_admin.navigations.inventory');
   }

   public function edit(Request $request)
   {
      $price = $request->input('price');
      $status = $request->input('status');
      $sku = $request->input('sku');

      try {
            $update = inventory::where('sku', $sku)->update([
                     'price' => $price,
                     'status' => $status,
                  ]);

            return redirect()->back()->with('success', 'Updated');
      } catch (ModelNotFoundException $e) {
         return redirect()->back()->with('error', 'Model not found');
      } catch (\Exception $e) {
          return redirect()->back()->with('error', 'Error in Updating');
      }
   }

   public function discount (Request $request){
      $product_id = $request->input('product_id');
      $discountPercent = $request->input('discount');
      $starts_at = $request->input('starts_at');
      $ends_at = $request->input('ends_at');

            try {
         DB::transaction(function () use ($product_id,  $discountPercent, $starts_at, $ends_at) {
            Discount::where('product_id', $product_id)->delete();
            Discount::create([
                  'product_id' => $product_id,
                  'discount_value' => $discountPercent,
                  'starts_at' => $starts_at,
                  'ends_at' => $ends_at,
            ]);
         });

         return redirect()->back()->with('success', 'Discount created successfully');
      } catch (\Exception $e) {
         Log::error('Discount creation failed: '.$e->getMessage());
         return redirect()->back()->with('error', 'Error creating discount');
      }
   }
}
