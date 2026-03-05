<?php

namespace App\Http\Controllers;

use App\Models\inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
   public function  inventory (){
        return view ('users_admin.navigations.inventory');
   }

   public function edit (Request $request){
      
   }
}
