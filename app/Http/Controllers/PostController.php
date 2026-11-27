<?php

namespace App\Http\Controllers;

use App\Support\Content;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('insights.index', [
            'posts' => Content::posts(),
        ]);
    }

    public function show(string $slug): View
    {
        $post = Content::post($slug);

        abort_if($post === null, 404);

        return view('insights.show', [
            'post' => $post,
            'more' => Content::posts()->where('slug', '!=', $slug)->take(2)->values(),
        ]);
    }
}
