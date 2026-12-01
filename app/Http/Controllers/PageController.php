<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Gallery;
use App\Models\Message;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\Video;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'categories' => Category::withCount(['products' => fn ($q) => $q->active()])->orderBy('sort_order')->get(),
            'featured' => Product::active()->withRating()->where('is_featured', true)->with('category')->latest()->take(8)->get(),
            'galleries' => Gallery::published()->orderBy('sort_order')->take(8)->get(),
            'videos' => Video::published()->orderBy('sort_order')->take(3)->get(),
            'testimonials' => Testimonial::where('is_published', true)->latest('id')->take(6)->get(),
        ]);
    }

    public function about()
    {
        return view('pages.about', [
            'galleries' => Gallery::published()->where('tag', 'Workshop')->orderBy('sort_order')->take(2)->get(),
            'testimonials' => Testimonial::where('is_published', true)->latest('id')->take(3)->get(),
        ]);
    }

    public function guide()
    {
        return view('pages.guide');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{8,30}$/'],
            'subject' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:3000'],
        ]);

        Message::create($data);

        return redirect()->route('contact')->with('success', 'Terima kasih! Pesan Anda sudah kami terima dan akan segera dibalas.');
    }

    public function testimonialStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'role' => ['nullable', 'string', 'max:100'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'content' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'name.required' => 'Tulis nama Anda.',
            'rating.required' => 'Pilih jumlah bintang terlebih dahulu.',
            'rating.between' => 'Pilih jumlah bintang antara 1 sampai 5.',
            'content.required' => 'Tulis ulasan Anda.',
            'content.min' => 'Ulasan minimal 3 karakter.',
            'content.max' => 'Ulasan maksimal 1000 karakter.',
        ]);

        Testimonial::create([
            'name' => trim($data['name']),
            'role' => filled($data['role'] ?? null) ? trim($data['role']) : null,
            'rating' => (int) $data['rating'],
            'content' => trim($data['content']),
            'is_published' => true,
        ]);

        return redirect()->to(route('home').'#testimoni')
            ->with('success', 'Terima kasih! Ulasan Anda sudah tayang.');
    }
}
