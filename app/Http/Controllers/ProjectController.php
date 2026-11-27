<?php

namespace App\Http\Controllers;

use App\Support\Content;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view('work.index', [
            'projects' => Content::projects(),
        ]);
    }

    public function show(string $slug): View
    {
        $project = Content::project($slug);

        abort_if($project === null, 404);

        $projects = Content::projects()->values();
        $position = $projects->search(fn ($item) => $item->slug === $slug);

        return view('work.show', [
            'project' => $project,
            'next' => $projects->get(($position + 1) % max($projects->count(), 1)),
        ]);
    }
}
