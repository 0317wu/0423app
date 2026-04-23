<?php

namespace App\Http\Controllers;

use App\Services\AppleMusic;
use Illuminate\View\View;

class PodcastController extends Controller
{
    public function __construct(
        protected AppleMusic $apple,
    ) {}

    public function index(): View
    {
        return view('podcasts.index', [
            'podcasts' => $this->apple->listPodcasts(),
        ]);
    }

    public function show(string $id): View
    {
        return view('podcasts.show', [
            'podcast' => $this->apple->findPodcast($id),
        ]);
    }
}