<?php

namespace App\Http\Controllers;

use App\Models\Video;

class VideoController extends Controller
{
    public function index()
    {
        return view('pages.videos', [
            'videos' => Video::published()->orderBy('sort_order')->get(),
        ]);
    }
}
