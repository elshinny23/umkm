<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        return view('admin.gallery.index', [
            'items' => Gallery::orderBy('sort_order')->latest('id')->paginate(18),
        ]);
    }

    public function create()
    {
        return view('admin.gallery.form', ['item' => new Gallery(['sort_order' => 0, 'is_published' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, imageRequired: true);
        $data['image'] = $request->file('image')->store('uploads/gallery', 'public');

        Gallery::create($data);

        return redirect()->route('admin.gallery.index')->with('success', 'Foto ditambahkan ke galeri.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.gallery.form', ['item' => $gallery]);
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $data = $this->validated($request, imageRequired: false);

        if ($request->hasFile('image')) {
            Gallery::deleteUploaded($gallery->image);
            $data['image'] = $request->file('image')->store('uploads/gallery', 'public');
        }

        $gallery->update($data);

        return redirect()->route('admin.gallery.index')->with('success', 'Galeri diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        Gallery::deleteUploaded($gallery->image);
        $gallery->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Foto dihapus.');
    }

    protected function validated(Request $request, bool $imageRequired): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'caption' => ['nullable', 'string', 'max:255'],
            'tag' => ['nullable', 'string', 'max:60'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
        ]);

        $data['is_published'] = $request->boolean('is_published');
        unset($data['image']);

        return $data;
    }
}
