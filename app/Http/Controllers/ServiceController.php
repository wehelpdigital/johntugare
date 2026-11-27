<?php

namespace App\Http\Controllers;

use App\Support\Content;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('services.index', [
            'services' => Content::services(),
        ]);
    }

    public function show(string $slug): View
    {
        $service = Content::service($slug);

        abort_if($service === null, 404);

        return view('services.show', [
            'service' => $service,
            'related' => Content::services()->where('slug', '!=', $slug)->take(3)->values(),
            'projects' => Content::featuredProjects(2),
        ]);
    }
}
