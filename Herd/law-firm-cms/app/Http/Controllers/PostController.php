<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\SiteSetting;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('blog.index', [
            'settings' => SiteSetting::publicSettings(),
            'posts' => Post::query()->published()->with('category')->latest('published_at')->paginate(9),
        ]);
    }

    public function show(string $slug): View
    {
        $post = Post::query()
            ->published()
            ->where('slug', $slug)
            ->with('category')
            ->firstOrFail();

        return view('blog.show', ['post' => $post, 'settings' => SiteSetting::publicSettings()]);
    }
}
