<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Daftar akun (hanya baca). Sengaja TIDAK ada fitur mengubah role lewat web
 * agar tidak ada celah menaikkan akun menjadi admin. Admin baru dibuat lewat
 * seeder atau `php artisan tinker` (lihat README).
 */
class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = mb_substr(trim((string) $request->query('q', '')), 0, 100);

        $users = User::withCount('orders')
            ->when($search !== '', function ($q) use ($search) {
                $like = '%'.addcslashes($search, '%_\\').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like));
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search'));
    }
}
