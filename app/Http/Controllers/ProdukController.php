<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Models\Kuliner;
use App\Models\Event;
use App\Models\Kerajinan;
use Illuminate\Http\Request;


class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->get('kategori', 'all');
        $products = collect();

        // Load Tours (tanpa relasi mainImage dan images karena menggunakan kolom main_image)
        if ($kategori === 'all' || $kategori === 'tour') {
            $tours = Tour::with(['routes']) // Hanya load routes
                ->latest()
                ->get()
                ->map(function ($tour) {
                    $tour->kategori = 'tour';
                    return $tour;
                });
            $products = $products->merge($tours);
        }

             // Load Kuliners (dengan relasi menus saja, karena gambar sudah di kolom gambar_restoran)
        if ($kategori === 'all' || $kategori === 'kuliner') {
            $kuliner = Kuliner::with(['menus']) // Ganti dari images,mainImage ke menus
                ->latest()
                ->get()
                ->map(function ($kuliner) {
                    $kuliner->kategori = 'kuliner';
                    return $kuliner;
                });
            $products = $products->merge($kuliner);
        }


        // Load Events (dengan relasi)
        if ($kategori === 'all' || $kategori === 'event') {
            $events = Event::with(['images', 'mainImage'])
                ->latest()
                ->get()
                ->map(function ($event) {
                    $event->kategori = 'event';
                    return $event;
                });
            $products = $products->merge($events);
        }

        // Load Kerajinans (dengan relasi)
        if ($kategori === 'all' || $kategori === 'kerajinan') {
            $kerajinan = Kerajinan::with(['images', 'mainImage'])
                ->latest()
                ->get()
                ->map(function ($kerajinan) {
                    $kerajinan->kategori = 'kerajinan';
                    return $kerajinan;
                });
            $products = $products->merge($kerajinan);
        }

        $products = $products->sortByDesc('created_at');

        return view('daftar-produk', compact('products', 'kategori'));
    }

    public function show($kategori, $slug)
    {
        switch ($kategori) {
            case 'tour':
                return redirect()->route('tour.show', $slug);
                
            case 'kuliner':
                return redirect()->route('kuliner.show', $slug);
                
            case 'event':
                return redirect()->route('event.show', $slug);
                
            case 'kerajinan':
                return redirect()->route('kerajinan.show', $slug);
                
            default:
                abort(404, 'Kategori tidak ditemukan');
        }
    }
}

