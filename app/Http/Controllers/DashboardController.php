<?php
// filepath: app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Models\Kerajinan;
use App\Models\Kuliner;
use App\Models\Event;
use App\Models\TourGuide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Hitung statistik dengan error handling
        $stats = [
            'tours' => $this->safeCount(Tour::class),
            'kuliners' => $this->safeCount(Kuliner::class),
            'events' => $this->safeCount(Event::class),
            'kerajinans' => $this->safeCount(Kerajinan::class),
            'tour_guides' => $this->safeCount(TourGuide::class),
        ];

        $stats['total'] = $stats['tours'] + $stats['kuliners'] + $stats['events'] + $stats['kerajinans'];

        return view('dashboard', compact('user', 'stats'));
    }

    private function safeCount($modelClass)
    {
        try {
            // Cek apakah tabel ada dan memiliki kolom created_by
            $model = new $modelClass;
            $tableName = $model->getTable();
            
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'created_by')) {
                return $modelClass::where('created_by', Auth::id())->count();
            }
            
            return 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    public function produk(Request $request)
    {
        $kategori = $request->get('kategori', 'all');
        
        $products = [];
        
        if ($kategori === 'all' || $kategori === 'tour') {
            $tours = Tour::all()->map(function($item) {
                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'description' => $item->description,
                    'image_path' => $item->main_image ?? 'images/default.jpg',
                    'kategori' => 'tour'
                ];
            });
            $products = array_merge($products, $tours->toArray());
        }
        
        if ($kategori === 'all' || $kategori === 'kerajinan') {
            $kerajinan = Kerajinan::all()->map(function($item) {
                return [
                    'id' => $item->id,
                    'title' => $item->title ?? $item->name,
                    'description' => $item->description,
                    'image_path' => $item->main_image ?? $item->image_path ?? 'images/default.jpg',
                    'kategori' => 'kerajinan'
                ];
            });
            $products = array_merge($products, $kerajinan->toArray());
        }
        
        if ($kategori === 'all' || $kategori === 'kuliner') {
            $kuliner = Kuliner::all()->map(function($item) {
                return [
                    'id' => $item->id,
                    'title' => $item->title ?? $item->name,
                    'description' => $item->description,
                    'image_path' => $item->main_image ?? $item->image_path ?? 'images/default.jpg',
                    'kategori' => 'kuliner'
                ];
            });
            $products = array_merge($products, $kuliner->toArray());
        }
        
        if ($kategori === 'all' || $kategori === 'event') {
            $events = Event::all()->map(function($item) {
                return [
                    'id' => $item->id,
                    'title' => $item->title ?? $item->name,
                    'description' => $item->description,
                    'image_path' => $item->main_image ?? $item->image_path ?? 'images/default.jpg',
                    'kategori' => 'event'
                ];
            });
            $products = array_merge($products, $events->toArray());
        }
        
        return view('daftar-produk', compact('products', 'kategori'));
    }

    public function show($type, $id)
    {
        $product = null;
        $viewName = '';
        
        switch($type) {
            case 'tour':
                $product = Tour::findOrFail($id);
                $viewName = 'detail-tour';
                break;
            case 'kerajinan':
                $product = Kerajinan::findOrFail($id);
                $viewName = 'detail-kerajinan';
                break;
            case 'kuliner':
                $product = Kuliner::findOrFail($id);
                $viewName = 'detail-kuliner';
                break;
            case 'event':
                $product = Event::findOrFail($id);
                $viewName = 'detail-event';
                break;
            default:
                abort(404);
        }
        
        return view($viewName, compact('product', 'type'));
    }
}