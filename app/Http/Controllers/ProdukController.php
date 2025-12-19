<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Models\Kuliner;
use App\Models\Event;
use App\Models\Kerajinan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->get('kategori', 'all');
        $uid = Auth::id();

        $products = collect();

        // Tours milik user
        if ($kategori === 'all' || $kategori === 'tour') {
            $tours = Tour::with(['routes'])
                ->where('created_by', $uid)
                ->latest()
                ->get()
                ->map(function ($tour) {
                    $tour->kategori = 'tour';
                    return $tour;
                });
            $products = $products->merge($tours);
        }

        // Kuliner milik user
        if ($kategori === 'all' || $kategori === 'kuliner') {
            $kuliner = Kuliner::with(['menus'])
                ->where('created_by', $uid)
                ->latest()
                ->get()
                ->map(function ($item) {
                    $item->kategori = 'kuliner';
                    return $item;
                });
            $products = $products->merge($kuliner);
        }

        // Kerajinan milik user
        if ($kategori === 'all' || $kategori === 'kerajinan') {
            $crafts = Kerajinan::select('id','title','slug','description','main_image','created_at','created_by')
                ->where('created_by', $uid)
                ->latest()
                ->get()
                ->each(fn($m) => $m->kategori = 'kerajinan');

            $products = $products->merge($crafts);
        }

        // Event milik user
        if ($kategori === 'all' || $kategori === 'event') {
            $events = Event::with(['images', 'mainImage'])
                ->where('created_by', $uid)
                ->latest()
                ->get()
                ->map(function ($event) {
                    $event->kategori = 'event';
                    return $event;
                });
            $products = $products->merge($events);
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

