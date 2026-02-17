<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
 public function index(Request $request)
{
    $section = $request->query('section');

    $user = Auth::user();

    $articles = null;
    $users = null;

    // Articles
    if ($section == 'articles') {

        if ($user->role == 'admin') {

            $articles = Article::latest()
                        ->paginate(5);

        } else {

            $articles = Article::where('user_id',$user->id)
                        ->latest()
                        ->paginate(5);
        }

        $articles->appends([
            'section' => 'articles'
        ]);
    }


    // Users
    if ($section == 'users' && $user->role=='admin') {

        $users = User::latest()
                ->paginate(5);

        $users->appends([
            'section'=>'users'
        ]);
    }


    // Profile
    if ($section == 'profile') {
        $user = Auth::user();
    }


    return view('dashboard', compact(
        'section',
        'articles',
        'users',
        'user'
    ));
}

}
