<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        return view('page.profile', [
            'user' => Auth::user()
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user(); /** @var User $user */

        $request->validate([
            'name'   => 'required',
            'email'  => 'required|email',
            'avatar' => 'nullable|image|max:2048'
        ]);

        $user->name  = $request->name;
        $user->email = $request->email;

        if ($request->hasFile('avatar')) {

            $path = $request->file('avatar')
                           ->store('avatars', 'public');

            $user->avatar = $path;
        }

        $user->save();

        return back()->with('success','Updated Successfully');
    }
}
