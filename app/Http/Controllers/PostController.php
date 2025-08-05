<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PostController extends Controller
{
    use AuthorizesRequests;

    public function index(): View
    {
        $posts = Post::where('user_id', Auth::id())->latest()->paginate(10);
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = \App\Models\Category::orderBy('name')->get();
        return view('posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'status' => 'required|string',
            'categories' => 'array',
            'categories.*' => 'exists:categories,id',
        ]);
        $post = $request->user()->posts()->create($data);
        if ($request->has('categories')) {
            $post->categories()->sync($request->input('categories'));
        }
        return redirect()->route('posts.index')->with('status', 'Post creado correctamente.');
    }

    public function edit($id)
    {
        $post = \App\Models\Post::findOrFail($id);
        $categories = \App\Models\Category::orderBy('name')->get();
        return view('posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $post = \App\Models\Post::findOrFail($id);
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'status' => 'required|string',
            'categories' => 'array',
            'categories.*' => 'exists:categories,id',
        ]);
        $post->update($data);
        if ($request->has('categories')) {
            $post->categories()->sync($request->input('categories'));
        }
        return redirect()->route('posts.index')->with('status', 'Post actualizado correctamente.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post eliminado.');
    }

    public function show(Post $post): View
    {
        if ($post->status !== 'published') {
            abort(404);
        }
        return view('posts.show', compact('post'));
    }

    // Listado público de posts
    public function publicIndex(Request $request)
    {
        $query = \App\Models\Post::where('status', 'published');
        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where('title', 'like', "%{$q}%");
        }
        if ($request->filled('category')) {
            $category = $request->input('category');
            $query->whereHas('categories', function($q) use ($category) {
                $q->where('categories.id', $category);
            });
        }
        $posts = $query->latest()->paginate(10)->withQueryString();
        $categories = \App\Models\Category::orderBy('name')->get();
        return view('posts.public_index', compact('posts', 'categories'));
    }

    // Vista pública de post individual
    public function publicShow($id)
    {
        $post = \App\Models\Post::where('id', $id)->where('status', 'published')->firstOrFail();
        $author = $post->user;
        return view('posts.public_show', compact('post', 'author'));
    }
}
