<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Models\Product;

class ModelController extends Controller
{
    public function view()
    {
        return view('users_customers.navigations.model-view');
    }

public function UploadModel(Request $request)
    { 
        $request->validate([
            'model' => 'required|file|mimetypes:model/gltf-binary,application/octet-stream',
            'hotspots' => 'required|json',
            'product_id' => 'required|string',
        ]);

        $encryptedProductId = $request->input('product_id');

        $products = Product::where('product_id', $encryptedProductId)->first();
        if (!$products) {
            return response()->json(['error' => 'No product exists'], 404);
        }

        try {
            $decryptId = Crypt::decryptString($encryptedProductId);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid product ID'], 400);
        }

        $Modelfolder = 'product_list/' . $decryptId . '/Model/';
        Storage::disk('public')->makeDirectory($Modelfolder);  // Ensure folder exists

        // Remove existing GLB
        $existingGlb = collect(Storage::disk('public')->files($Modelfolder))
            ->filter(fn($file) => preg_match('/\.(glb)$/i', $file))
            ->first();
        if ($existingGlb) {
            Storage::disk('public')->delete($existingGlb);
        }

        // Save new GLB
        $file = $request->file('model');
        $fileName = time() . '_' . $file->getClientOriginalName();
        try {
            $file->storeAs($Modelfolder, $fileName, 'public');
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to save GLB file: ' . $e->getMessage()], 500);
        }

        // Update the specific product instance (not all products) - FIXED HERE
        $products->update([
            'HasModel' => true,  // Use true for boolean
        ]);

        // Handle hotspots
        $hotspotsJsonPath = public_path('data/hotspot/hotspot.json');
        $hotspotsDir = dirname($hotspotsJsonPath);
        if (!File::exists($hotspotsDir)) {
            File::makeDirectory($hotspotsDir, 0755, true);
        }

        $existingHotspots = File::exists($hotspotsJsonPath) ? json_decode(File::get($hotspotsJsonPath), true) ?? [] : [];
        $existingHotspots = array_filter($existingHotspots, fn($h) => $h['product_id'] !== $encryptedProductId);

        $newHotspots = json_decode($request->input('hotspots'), true) ?? [];
        $nextId = count($existingHotspots) > 0 ? max(array_column($existingHotspots, 'id')) + 1 : 1;
        foreach ($newHotspots as $hotspot) {
            $existingHotspots[] = [
                'id' => $nextId++,
                'product_id' => $encryptedProductId,
                'label' => $hotspot['label'],
                'x' => $hotspot['position']['x'],
                'y' => $hotspot['position']['y'],
                'z' => $hotspot['position']['z'],
            ];
        }

        File::put($hotspotsJsonPath, json_encode($existingHotspots, JSON_PRETTY_PRINT));

        return redirect()->back()->with('success', 'Model and hotspots updated.');
    }
}
