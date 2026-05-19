<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggleCommentLike(Comment $comment)
    {
        $like = $comment->likes()->where('user_id', auth()->id())->first();

        if ($like) {
            $like->delete(); 
        } else {
            $comment->likes()->create(['user_id' => auth()->id()]); 
        }

        return back()->withFragment('comments');
    }
}
