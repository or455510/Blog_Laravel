<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
class CommentController extends Controller
{
public function store(Request $request)
{
    $request->validate([
        'comment'=>'required|min:2'
    ]);

    Comment::create([
        'article_id'=>$request->article_id,
        'user_id'=>auth()->id(),
        'parent_id'=>$request->parent_id,
        'comment'=>$request->comment,
    ]);

    return back();
}


    public function update(Request $request,$id){

        $comment = Comment::where('id',$id)
                 ->where('user_id',auth()->id())
                 ->firstOrFail();

        $comment->update([
            'comment'=>$request->comment
        ]);

        return back();
    }

    public function destroy($id){

        Comment::where('id',$id)
        ->where('user_id',auth()->id())
        ->delete();

        return back();
    }
}
