<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    public function store(Request $request, Post $post): RedirectResponse
    {
        $data = $request->validate([
            'content' => 'required|string|max:1000',
            'author_name' => 'nullable|string|max:255',
        ]);
        $data['post_id'] = $post->id;
        if (Auth::check()) {
            $data['user_id'] = Auth::id();
            $data['author_name'] = Auth::user()->name;
            $data['is_public'] = true;
            $data['is_approved'] = true;
        }
        Comment::create($data);
        return back()->with('success', 'Comentario enviado y publicado.');
    }

    // Guardar comentario público
    public function storePublic(Request $request, $postId)
    {
        if (Auth::check()) {
            $data = $request->validate([
                'body' => 'required|string|max:1000',
            ]);
            $data['author_name'] = Auth::user()->name;
            $data['author_email'] = Auth::user()->email;
            $data['user_id'] = Auth::id();
        } else {
            $data = $request->validate([
                'author_name' => 'required|string|max:100',
                'author_email' => 'required|email|max:100',
                'body' => 'required|string|max:1000',
            ]);
        }
        $data['post_id'] = $postId;
        $data['is_public'] = true;
        $data['is_approved'] = true;
        $data['content'] = $data['body'];
        unset($data['body']);
        \App\Models\Comment::create($data);
        return back()->with('status', 'Comentario enviado y publicado.');
    }
}
