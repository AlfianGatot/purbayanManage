<?php
// filepath: app/Http/Controllers/Api/ProdukApiController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\Kuliner;
use App\Models\Event;
use App\Models\Kerajinan;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProdukApiController extends Controller
{
    /**
     * Dapatkan daftar semua produk
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $kategori = $request->get('kategori', 'all');
            $limit = $request->get('limit', 10);
            $page = $request->get('page', 1);
            
            $products = collect();

            // Load Tours
            if ($kategori === 'all' || $kategori === 'tour') {
                $tours = Tour::with(['images', 'mainImage', 'routes'])
                    ->latest()
                    ->get()
                    ->map(function ($tour) {
                        return $this->formatTourData($tour);
                    });
                $products = $products->merge($tours);
            }

            // Load Kuliners
            if ($kategori === 'all' || $kategori === 'kuliner') {
                $kuliners = Kuliner::with(['images', 'mainImage'])
                    ->latest()
                    ->get()
                    ->map(function ($kuliner) {
                        return $this->formatKulinerData($kuliner);
                    });
                $products = $products->merge($kuliners);
            }

            // Load Events
            if ($kategori === 'all' || $kategori === 'event') {
                $events = Event::with(['images', 'mainImage'])
                    ->latest()
                    ->get()
                    ->map(function ($event) {
                        return $this->formatEventData($event);
                    });
                $products = $products->merge($events);
            }

            // Load Kerajinans
            if ($kategori === 'all' || $kategori === 'kerajinan') {
                $kerajinans = Kerajinan::with(['images', 'mainImage'])
                    ->latest()
                    ->get()
                    ->map(function ($kerajinan) {
                        return $this->formatKerajinanData($kerajinan);
                    });
                $products = $products->merge($kerajinans);
            }

            // Sort dan pagination manual
            $products = $products->sortByDesc('created_at')->values();
            $total = $products->count();
            
            // Manual pagination
            $offset = ($page - 1) * $limit;
            $paginatedProducts = $products->slice($offset, $limit)->values();

            return response()->json([
                'success' => true,
                'message' => 'Data produk berhasil diambil',
                'data' => [
                    'products' => $paginatedProducts,
                    'pagination' => [
                        'current_page' => (int) $page,
                        'per_page' => (int) $limit,
                        'total' => $total,
                        'last_page' => ceil($total / $limit),
                        'from' => $offset + 1,
                        'to' => min($offset + $limit, $total)
                    ],
                    'filters' => [
                        'kategori' => $kategori
                    ]
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data produk',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Dapatkan detail produk berdasarkan kategori dan slug
     */
    public function show($kategori, $slug): JsonResponse
    {
        try {
            $product = null;

            switch ($kategori) {
                case 'tour':
                    $product = Tour::with(['images', 'mainImage', 'routes'])
                        ->where('slug', $slug)
                        ->first();
                    if ($product) {
                        $product = $this->formatTourDataDetail($product);
                    }
                    break;

                case 'kuliner':
                    $product = Kuliner::with(['images', 'mainImage'])
                        ->where('slug', $slug)
                        ->first();
                    if ($product) {
                        $product = $this->formatKulinerDataDetail($product);
                    }
                    break;

                case 'event':
                    $product = Event::with(['images', 'mainImage'])
                        ->where('slug', $slug)
                        ->first();
                    if ($product) {
                        $product = $this->formatEventDataDetail($product);
                    }
                    break;

                case 'kerajinan':
                    $product = Kerajinan::with(['images', 'mainImage'])
                        ->where('slug', $slug)
                        ->first();
                    if ($product) {
                        $product = $this->formatKerajinanDataDetail($product);
                    }
                    break;

                default:
                    return response()->json([
                        'success' => false,
                        'message' => 'Kategori tidak valid'
                    ], 400);
            }

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk tidak ditemukan'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Detail produk berhasil diambil',
                'data' => $product
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail produk',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Dapatkan daftar kategori yang tersedia
     */
    public function categories(): JsonResponse
    {
        try {
            $categories = [
                [
                    'key' => 'tour',
                    'name' => 'Tour Wisata',
                    'description' => 'Paket wisata dan tour guide',
                    'count' => Tour::count()
                ],
                [
                    'key' => 'kuliner',
                    'name' => 'Kuliner',
                    'description' => 'Tempat makan dan kuliner lokal',
                    'count' => Kuliner::count()
                ],
                [
                    'key' => 'event',
                    'name' => 'Event',
                    'description' => 'Event dan acara wisata',
                    'count' => Event::count()
                ],
                [
                    'key' => 'kerajinan',
                    'name' => 'Kerajinan',
                    'description' => 'Produk kerajinan lokal',
                    'count' => Kerajinan::count()
                ]
            ];

            return response()->json([
                'success' => true,
                'message' => 'Daftar kategori berhasil diambil',
                'data' => $categories
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil daftar kategori',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // =========================================================================
    // HELPER METHODS - Format Data untuk Response (LIST)
    // =========================================================================

    private function formatTourData($tour)
    {
        return [
            'slug' => $tour->slug,
            'title' => $tour->title,
            'subtitle' => $this->generateSubtitle($tour, 'tour'), // 👈 Changed
            'hero' => $tour->main_image ? asset('storage/' . $tour->main_image) : null,
            'image' => $tour->main_image ? asset('storage/' . $tour->main_image) : null,
            'location' => $tour->address,
            'schedule' => 'Daily, 09:00 and 15:00',
            'duration' => $tour->duration,
            'group' => $tour->capacity ? "2–{$tour->capacity} people" : '2–10 people',
            'price' => $tour->price ? "IDR " . number_format($tour->price, 0, ',', '.') : null,
            'category' => ['tour', 'culture'],
            'created_at' => $tour->created_at,
            'updated_at' => $tour->updated_at
        ];
    }

    private function formatKulinerData($kuliner)
    {
        return [
            'slug' => $kuliner->slug,
            'title' => $kuliner->title,
            'subtitle' => $this->generateSubtitle($kuliner, 'kuliner'), // 👈 Changed
            'hero' => $kuliner->main_image ? asset('storage/' . $kuliner->main_image) : null,
            'image' => $kuliner->main_image ? asset('storage/' . $kuliner->main_image) : null,
            'location' => $kuliner->address,
            'schedule' => $kuliner->opening_hours ?? 'Daily, 10:00 - 22:00',
            'duration' => '1-2 hours',
            'group' => '1–50 people',
            'price' => $kuliner->price ? "IDR " . number_format($kuliner->price, 0, ',', '.') : ($kuliner->price_range ?? 'Varies'),
            'category' => ['kuliner', 'food'],
            'created_at' => $kuliner->created_at,
            'updated_at' => $kuliner->updated_at
        ];
    }

    private function formatEventData($event)
    {
        return [
            'slug' => $event->slug,
            'title' => $event->title,
            'subtitle' => $this->generateSubtitle($event, 'event'), // 👈 Changed
            'hero' => $event->main_image ? asset('storage/' . $event->main_image) : null,
            'image' => $event->main_image ? asset('storage/' . $event->main_image) : null,
            'location' => $event->address,
            'schedule' => $event->event_date ? date('d M Y', strtotime($event->event_date)) . ($event->event_time ? ', ' . $event->event_time : '') : 'TBA',
            'duration' => '2-4 hours',
            'group' => '10–100 people',
            'price' => $event->price ? "IDR " . number_format($event->price, 0, ',', '.') : ($event->ticket_price ?? 'Free'),
            'category' => ['event', 'entertainment'],
            'created_at' => $event->created_at,
            'updated_at' => $event->updated_at
        ];
    }

    private function formatKerajinanData($kerajinan)
    {
        return [
            'slug' => $kerajinan->slug,
            'title' => $kerajinan->title,
            'subtitle' => $this->generateSubtitle($kerajinan, 'kerajinan'), // 👈 Changed
            'hero' => $kerajinan->main_image ? asset('storage/' . $kerajinan->main_image) : null,
            'image' => $kerajinan->main_image ? asset('storage/' . $kerajinan->main_image) : null,
            'location' => $kerajinan->address,
            'schedule' => 'Daily, 08:00 - 17:00',
            'duration' => '1-2 hours',
            'group' => '1–20 people',
            'price' => $kerajinan->price ? "IDR " . number_format($kerajinan->price, 0, ',', '.') : ($kerajinan->price_range ?? 'Varies'),
            'category' => ['kerajinan', 'handcraft'],
            'created_at' => $kerajinan->created_at,
            'updated_at' => $kerajinan->updated_at
        ];
    }

    // =========================================================================
    // HELPER METHODS - Format Data untuk Response DETAIL
    // =========================================================================

    private function formatTourDataDetail($tour)
    {
        return [
            'slug' => $tour->slug,
            'title' => $tour->title,
            'subtitle' => $this->generateSubtitle($tour, 'tour'), // 👈 Changed
            'hero' => $tour->main_image ? asset('storage/' . $tour->main_image) : null,
            'image' => $tour->main_image ? asset('storage/' . $tour->main_image) : null,
            'location' => $tour->address,
            'schedule' => 'Daily, 09:00 and 15:00',
            'duration' => $tour->duration,
            'group' => $tour->capacity ? "2–{$tour->capacity} people" : '2–10 people',
            'price' => $tour->price ? "IDR " . number_format($tour->price, 0, ',', '.') : null,
            'category' => ['tour', 'culture'],
            
            // Detail fields
            'about' => $tour->description,
            'facilities' => $tour->facilities,
            'phone' => $tour->phone,
            'maps_link' => $tour->maps_link,
            
            // Itinerary dari routes
            'itinerary' => $tour->routes ? $tour->routes->map(function ($route, $index) {
                return [
                    'title' => $route->place,
                    'minutes' => $this->parseDuration($route->duration),
                    'description' => $route->description ?? 'Explore and enjoy this amazing destination',
                ];
            })->toArray() : [],
            
            // Meeting points (default values, bisa disesuaikan)
            'meetingPoints' => [
                [
                    'type' => 'WALK IN',
                    'icon' => 'walk',
                    'title' => $tour->title . ' Meeting Point',
                    'note' => 'Meet at the main entrance 15 minutes before departure',
                    'address' => $tour->address,
                ],
                [
                    'type' => 'CAR',
                    'icon' => 'car',
                    'title' => 'Hotel Pickup',
                    'note' => 'Free hotel pickup available in central area',
                    'address' => $tour->address,
                ]
            ],
            
            // Additional images
            'images' => $tour->images ? $tour->images->map(function ($image) {
                return [
                    'id' => $image->id,
                    'path' => asset('storage/' . $image->path),
                    'alt' => $image->alt,
                    'is_primary' => $image->is_primary ?? false,
                ];
            })->toArray() : [],
            
            'created_at' => $tour->created_at,
            'updated_at' => $tour->updated_at
        ];
    }

    private function formatKulinerDataDetail($kuliner)
    {
        return [
            'slug' => $kuliner->slug,
            'title' => $kuliner->title,
            'subtitle' => $this->generateSubtitle($kuliner, 'kuliner'), // 👈 Changed
            'hero' => $kuliner->main_image ? asset('storage/' . $kuliner->main_image) : null,
            'image' => $kuliner->main_image ? asset('storage/' . $kuliner->main_image) : null,
            'location' => $kuliner->address,
            'schedule' => $kuliner->opening_hours ?? 'Daily, 10:00 - 22:00',
            'duration' => '1-2 hours',
            'group' => '1–50 people',
            'price' => $kuliner->price ? "IDR " . number_format($kuliner->price, 0, ',', '.') : ($kuliner->price_range ?? 'Varies'),
            'category' => ['kuliner', 'food'],
            
            'about' => $kuliner->description,
            'facilities' => $kuliner->facilities,
            'phone' => $kuliner->phone,
            'maps_link' => $kuliner->maps_link,
            'opening_hours' => $kuliner->opening_hours,
            'price_range' => $kuliner->price_range,
            
            'images' => $kuliner->images ? $kuliner->images->map(function ($image) {
                return [
                    'id' => $image->id,
                    'path' => asset('storage/' . $image->path),
                    'alt' => $image->alt,
                    'is_primary' => $image->is_primary ?? false,
                ];
            })->toArray() : [],
            
            'created_at' => $kuliner->created_at,
            'updated_at' => $kuliner->updated_at
        ];
    }

    private function formatEventDataDetail($event)
    {
        return [
            'slug' => $event->slug,
            'title' => $event->title,
            'subtitle' => $this->generateSubtitle($event, 'event'), // 👈 Changed
            'hero' => $event->main_image ? asset('storage/' . $event->main_image) : null,
            'image' => $event->main_image ? asset('storage/' . $event->main_image) : null,
            'location' => $event->address,
            'schedule' => $event->event_date ? date('d M Y', strtotime($event->event_date)) . ($event->event_time ? ', ' . $event->event_time : '') : 'TBA',
            'duration' => '2-4 hours',
            'group' => '10–100 people',
            'price' => $event->price ? "IDR " . number_format($event->price, 0, ',', '.') : ($event->ticket_price ?? 'Free'),
            'category' => ['event', 'entertainment'],
            
            'about' => $event->description,
            'facilities' => $event->facilities,
            'phone' => $event->phone,
            'maps_link' => $event->maps_link,
            'event_date' => $event->event_date,
            'event_time' => $event->event_time,
            'ticket_price' => $event->ticket_price,
            
            'images' => $event->images ? $event->images->map(function ($image) {
                return [
                    'id' => $image->id,
                    'path' => asset('storage/' . $image->path),
                    'alt' => $image->alt,
                    'is_primary' => $image->is_primary ?? false,
                ];
            })->toArray() : [],
            
            'created_at' => $event->created_at,
            'updated_at' => $event->updated_at
        ];
    }

    private function formatKerajinanDataDetail($kerajinan)
    {
        return [
            'slug' => $kerajinan->slug,
            'title' => $kerajinan->title,
            'subtitle' => $this->generateSubtitle($kerajinan, 'kerajinan'), // 👈 Changed
            'hero' => $kerajinan->main_image ? asset('storage/' . $kerajinan->main_image) : null,
            'image' => $kerajinan->main_image ? asset('storage/' . $kerajinan->main_image) : null,
            'location' => $kerajinan->address,
            'schedule' => 'Daily, 08:00 - 17:00',
            'duration' => '1-2 hours',
            'group' => '1–20 people',
            'price' => $kerajinan->price ? "IDR " . number_format($kerajinan->price, 0, ',', '.') : ($kerajinan->price_range ?? 'Varies'),
            'category' => ['kerajinan', 'handcraft'],
            
            'about' => $kerajinan->description,
            'facilities' => $kerajinan->facilities,
            'phone' => $kerajinan->phone,
            'maps_link' => $kerajinan->maps_link,
            'materials' => $kerajinan->materials,
            'price_range' => $kerajinan->price_range,
            
            'images' => $kerajinan->images ? $kerajinan->images->map(function ($image) {
                return [
                    'id' => $image->id,
                    'path' => asset('storage/' . $image->path),
                    'alt' => $image->alt,
                    'is_primary' => $image->is_primary ?? false,
                ];
            })->toArray() : [],
            
            'created_at' => $kerajinan->created_at,
            'updated_at' => $kerajinan->updated_at
        ];
    }

    // =========================================================================
    // 👇 NEW METHOD: Generate Smart Subtitle
    // =========================================================================

    /**
     * Generate subtitle berdasarkan kategori dan data
     */
    private function generateSubtitle($item, $kategori)
    {
        // Jika ada description, gunakan yang dipotong
        if (!empty($item->description)) {
            return \Illuminate\Support\Str::limit($item->description, 100, '...');
        }

        // Default subtitle berdasarkan kategori
        $defaultSubtitles = [
            'tour' => [
                'Nikmati pengalaman wisata yang tak terlupakan dan jelajahi keindahan alam',
                'Bergabunglah dalam petualangan seru dan temukan tempat-tempat menakjubkan',
                'Rasakan sensasi berwisata dengan pemandu profesional dan fasilitas terbaik',
                'Jelajahi destinasi eksotis dengan paket lengkap dan harga terjangkau',
                'Ciptakan kenangan indah bersama keluarga di destinasi pilihan terbaik'
            ],
            'kuliner' => [
                'Nikmati cita rasa kuliner khas daerah yang autentik dan menggugah selera',
                'Temukan kelezatan makanan tradisional dengan cita rasa yang tak terlupakan',
                'Rasakan pengalaman kuliner istimewa di tempat yang nyaman dan bersih',
                'Jelajahi dunia rasa dengan menu spesial dan pelayanan yang ramah',
                'Cicipi hidangan lezat yang diolah dengan bahan-bahan segar pilihan'
            ],
            'event' => [
                'Bergabunglah dalam event menarik yang penuh dengan hiburan dan keseruan',
                'Nikmati acara spektakuler dengan pertunjukan yang memukau dan berkesan',
                'Rasakan pengalaman tak terlupakan di event terbesar tahun ini',
                'Saksikan pertunjukan hebat dan berinteraksi dengan komunitas yang luar biasa',
                'Hadiri event eksklusif dengan program menarik dan doorprize menggiurkan'
            ],
            'kerajinan' => [
                'Temukan kerajinan tangan berkualitas tinggi dengan sentuhan artistik yang unik',
                'Jelajahi dunia seni dan kerajinan dengan produk-produk eksklusif pilihan',
                'Dapatkan karya seni original yang dibuat dengan ketelitian dan dedikasi tinggi',
                'Koleksi kerajinan tradisional modern dengan nilai estetika yang memukau',
                'Temukan produk handmade berkualitas dengan desain yang elegan dan fungsional'
            ]
        ];

        // Pilih subtitle random dari kategori
        $subtitles = $defaultSubtitles[$kategori] ?? $defaultSubtitles['tour'];
        
        // Gunakan hash dari slug untuk konsistensi (produk sama selalu dapat subtitle sama)
        $index = abs(crc32($item->slug ?? $item->title)) % count($subtitles);
        
        return $subtitles[$index];
    }

    /**
     * Helper function untuk parsing duration ke minutes
     */
    private function parseDuration($duration)
    {
        if (!$duration) return 30;
        
        // Extract numbers from duration string
        preg_match('/(\d+)/', $duration, $matches);
        $number = isset($matches[1]) ? (int)$matches[1] : 30;
        
        // Convert based on unit
        if (stripos($duration, 'hour') !== false || stripos($duration, 'jam') !== false) {
            return $number * 60;
        }
        
        return $number; // Assume it's already in minutes
    }
}