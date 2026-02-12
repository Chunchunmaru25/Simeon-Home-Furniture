<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->forceFill([
                'email_verified_at' => null,
            ]);
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function index(){
        return view('users_admin\navigations\profile\index');
    }

    public function ProfileEdit(){
        return view("layouts.profile.edit");
    }

    public function ProfileUpdate(Request $request)
    {
    session(['back_two' => url()->previous()]);

        $request->validate([
            'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = User::find(Auth::id());
        $image = $request->file('profile_image');

        $extension = $image->getClientOriginalExtension();
        $filename = Str::uuid() . '.' . $extension;
        $image->storeAs('profile_images/' . $user->user_id, $filename, 'public');


        $user->image_name = $filename;

        try {
            $imageData = file_get_contents($image->getRealPath());
            $user->profile_image = $imageData;
        } catch (\Exception $e) {
            $user->profile_image = null;
            Log::error('Failed to get image data: ' . $e->getMessage());
        }

        try {
            $user->save();
        } catch (QueryException $ex) {
            if (str_contains($ex->getMessage(), 'max_allowed_packet')) {
                Log::warning('Image too large for DB, saving only filename. User ID: ' . $user->id);
                $user->profile_image = null;
                $user->save();
            } else {
                throw $ex;
            }
        }

            return view('components.returnback-js', [
            'type' => 'success',
            'text' => 'Profile image updated successfully.',
        ]);
    }


}
