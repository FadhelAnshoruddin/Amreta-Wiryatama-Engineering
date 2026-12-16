<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function beranda(): View
    {
        return view('pages.beranda', [
            'layanan' => config('amreta.layanan'),
            'mitra' => config('amreta.mitra'),
        ]);
    }

    public function profil(): View
    {
        return view('pages.profil', ['layanan' => config('amreta.layanan')]);
    }

    public function kontak(): View
    {
        return view('pages.kontak');
    }

    public function layanan(string $slug): View
    {
        $semua = collect(config('amreta.layanan'));
        $item = $semua->firstWhere('slug', $slug);
        abort_if($item === null, 404);

        return view('pages.layanan', [
            'item' => $item,
            'lainnya' => $semua->where('slug', '!=', $slug)->take(3),
        ]);
    }
}
