<?php

namespace App\Http\Controllers\Category;
use App\Models\Category\Section\Products_Color;
use App\Models\Category\Section\Products_Material;
use App\Models\Category\Section\Products_Slug;
use App\Models\Category\Section\Products_Type;
use App\Models\Category\Section\Products_Room;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Section extends Controller
{
public function destroy($type, $id)
{
    $map = [
        'color' => Products_Color::class,
        'material' => Products_Material::class,
        'room' => Products_Room::class,
        'slug' => Products_Slug::class,
        'type' => Products_Type::class,
    ];

    if (!isset($map[$type])) {
        return back()->with('error', 'Delete Failed');
    }

    $model = $map[$type]::findOrFail($id);
    $model->delete();

    return back()->with('success', 'Delete Success');
}

public function edit(){
    return view('users_admin\navigations\EditCollection\EditCollection');
}

}
