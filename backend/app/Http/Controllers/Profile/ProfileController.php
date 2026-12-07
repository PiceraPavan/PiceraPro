<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('user.profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $uploadDir = public_path('uploads/profiles');
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $file = $request->file('photo');
            $filename = Str::uuid().'.'.$file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $user->update(['avatar' => 'uploads/profiles/'.$filename]);
        }

        return back()->with('success', 'Profile updated successfully!');
    }
}
