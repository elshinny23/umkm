<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VideoController extends Controller
{
    public function index()
    {
        return view('admin.videos.index', [
            'videos' => Video::orderBy('sort_order')->latest('id')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.videos.form', ['video' => new Video(['source_type' => 'youtube', 'sort_order' => 0, 'is_published' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, null);
        $this->storeFiles($request, $data, null);

        Video::create($data);

        return redirect()->route('admin.videos.index')->with('success', 'Video ditambahkan.');
    }

    public function edit(Video $video)
    {
        return view('admin.videos.form', ['video' => $video]);
    }

    public function update(Request $request, Video $video): RedirectResponse
    {
        $data = $this->validated($request, $video);
        $this->storeFiles($request, $data, $video);

        $video->update($data);

        return redirect()->route('admin.videos.index')->with('success', 'Video diperbarui.');
    }

    public function destroy(Video $video): RedirectResponse
    {
        Video::deleteUploaded($video->file_path);
        Video::deleteUploaded($video->thumbnail);
        $video->delete();

        return redirect()->route('admin.videos.index')->with('success', 'Video dihapus.');
    }

    protected function validated(Request $request, ?Video $existing): array
    {
        $type = $request->input('source_type');
        $needsFile = $type === 'file' && ! ($existing && $existing->file_path);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'source_type' => ['required', Rule::in(['youtube', 'file'])],
            // Hanya tautan YouTube yang diterima agar iframe tidak bisa diarahkan ke situs lain.
            'youtube_url' => [Rule::requiredIf($type === 'youtube'), 'nullable', 'url', 'max:255', 'regex:'.Video::YOUTUBE_REGEX],
            'video_file' => [$needsFile ? 'required' : 'nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:102400'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ], [
            'youtube_url.regex' => 'Masukkan tautan video YouTube yang valid (youtube.com atau youtu.be).',
        ]);

        $data['is_published'] = $request->boolean('is_published');

        if ($data['source_type'] === 'youtube') {
            $data['file_path'] = null; // dibersihkan di storeFiles bila ada file upload lama
        } else {
            $data['youtube_url'] = null;
        }

        unset($data['video_file']);

        return $data;
    }

    protected function storeFiles(Request $request, array &$data, ?Video $existing): void
    {
        if ($data['source_type'] === 'file') {
            if ($request->hasFile('video_file')) {
                if ($existing) {
                    Video::deleteUploaded($existing->file_path);
                }
                $data['file_path'] = $request->file('video_file')->store('uploads/videos', 'public');
            } else {
                $data['file_path'] = $existing?->file_path;
            }
        } elseif ($existing) {
            Video::deleteUploaded($existing->file_path);
        }

        if ($request->hasFile('thumbnail')) {
            if ($existing) {
                Video::deleteUploaded($existing->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('uploads/video-thumbs', 'public');
        }

        unset($data['thumbnail_file']);
    }
}
