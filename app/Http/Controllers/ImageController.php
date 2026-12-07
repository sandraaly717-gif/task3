<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ImageController extends Controller
{
     public function update(UpdateImageRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->image) {
            Storage::disk('public')->delete($user->image);
        }

        $user->update([
            'image' => $request->file('image')->store('images', 'public'),
        ]);

        return back()->with('status', 'image updated successfully');
    }
}
