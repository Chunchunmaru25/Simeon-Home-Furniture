<?php

namespace App\Http\Controllers\Users\Admin;
use App\Models\t_addproduct;
use App\Models\Category\Section\Products_Color;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Polyfill\Uuid\Uuid;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException;
use OpenAI\Laravel\Facades\OpenAI;
use Illuminate\Support\Facades\Cache;
use OpenAI\Exceptions\ErrorException; 

class DashboardController extends Controller
{
    public function allproducts()
    {
        return view('users_admin\navigations\allproducts');
    }

    public function productreviews()
    {
        return view('users_admin\navigations\productreviews');
    }

    public function productgallery()
    {
        return view('users_admin\navigations\productgallery');
    }

    // CONTENT

    // LAYOUTS REMOVE LATER
    public function addColor()
    {
        return view('layouts\dashboard\add-color');
    }

    public function dropZone(){
        return view ('layouts\reusable\dropzone');
    }

    public function hexPicker()
    {
        return view('layouts\hex-color-picker');
    }

    public function addMaterial()
    {
        return view('layouts\dashboard\add-material');
    }

    public function addSlug()
    {
        return view('layouts\dashboard\add-slug');
    }
    public function addType()
    {
        return view('layouts\dashboard\add-type');
    }
    public function addRoom()
    {
        return view('layouts\dashboard\add-room');
    }

    public function Modal (){
        return view ('layouts.reusable.modal');
    }

    public function ProductList(){
        return view('users_admin.contents.productgallery');
    }

    public function TryPage() {
        return view('trypage');
    }

        public function sendPrompt(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string|max:1000',
        ]);

        try {
            // Call OpenAI via the Laravel OpenAI facade
            $response = OpenAI::chat()->create([
                'model' => 'gpt-4.1-mini',
                'messages' => [
                    ['role' => 'user', 'content' => $request->prompt]
                ],
            ]);

            $reply = $response->choices[0]->message->content;

        } catch (ErrorException $e) {
            // Handle rate limit or other API errors
            $reply = "⚠️ OpenAI API rate limit exceeded. Please wait a few minutes and try again.";
        }

        return response()->json(['reply' => $reply]);
    }
}
