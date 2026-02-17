<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{

    /* ========================
        SHOW ALL ARTICLES
    =========================*/
    public function index()
    {

        $sliderArticles = Article::latest()->take(5)->get();

        $articles = Article::latest()->paginate(10);

        return view('index', compact('articles', 'sliderArticles'));
    }



    /* ========================
        CREATE FORM
    =========================*/
    public function create()
    {
        return view('articles.create');
    }



    /* ========================
        STORE NEW ARTICLE
    =========================*/
    public function store(Request $request)
    {

        $request->validate([

            'title'   => 'required|min:5',
            'content' => 'required|min:20',
            'image'   => 'nullable|image|max:2048',

        ]);


        /* Upload Image */

        if($request->hasFile('image')){

            $image = $request->file('image')
                            ->store('articles','public');

        }else{

            $image = null;

        }


        Article::create([

            'title'   => $request->title,
            'content' => $request->content,
            'image'   => $image,
            'status'  => 'published',
            'user_id' => Auth::id(),

        ]);


        return redirect()
                ->route('articles.index')
                ->with('success','Article Created Successfully');

    }



    /* ========================
        SHOW SINGLE ARTICLE
    =========================*/


public function show($id)
{
     $user = Auth::user();
    $article = Article::with('comments')->findOrFail($id);

    return view('article', compact('article', 'user'));
}


    /* ========================
        EDIT FORM
    =========================*/
    public function edit($id)
    {

        $article = Article::findOrFail($id);


        /* Security */

        if($article->user_id !== Auth::id()){

            abort(403);

        }


        return view('articles.edit', compact('article'));

    }



    /* ========================
        UPDATE ARTICLE
    =========================*/
    public function update(Request $request, $id)
    {

        $article = Article::findOrFail($id);


        if($article->user_id !== Auth::id()){

            abort(403);

        }


        $request->validate([

            'title'   => 'required|min:5',
            'content' => 'required|min:20',
            'image'   => 'nullable|image|max:2048',

        ]);


        /* Upload New Image */

        if($request->hasFile('image')){

            if($article->image){

                Storage::disk('public')->delete($article->image);

            }


            $image = $request->file('image')
                            ->store('articles','public');

        }else{

            $image = $article->image;

        }


        $article->update([

            'title'   => $request->title,
            'content' => $request->content,
            'image'   => $image,

        ]);


        return redirect()
                ->route('articles.show',$article->id)
                ->with('success','Article Updated Successfully');

    }



    /* ========================
        DELETE ARTICLE
    =========================*/
    public function destroy($id)
    {

        $article = Article::findOrFail($id);


        if($article->user_id !== Auth::id()){

            abort(403);

        }


        if($article->image){

            Storage::disk('public')->delete($article->image);

        }


        $article->delete();


        return redirect()
                ->route('articles.index')
                ->with('success','Article Deleted Successfully');

    }

}
