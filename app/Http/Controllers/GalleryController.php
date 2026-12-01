<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $tag = (string) $request->query('tag', '');

        $items = Gallery::published()
            ->when($tag !== '', fn ($q) => $q->where('tag', $tag))
            ->orderBy('sort_order')
            ->paginate(24)
            ->withQueryString();

        $tags = Gallery::published()->whereNotNull('tag')->distinct()->orderBy('tag')->pluck('tag');

        return view('pages.gallery', compact('items', 'tags', 'tag'));
    }
}
