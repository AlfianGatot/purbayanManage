<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Models\TourRoute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class TourController extends Controller
{
    // Method untuk menampilkan form tambah produk
    public function create()
    {
        return view('tambah-tour');
    }

    // Method untuk menyimpan data produk baru
    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'alamat' => 'required|string',
            'link_maps' => 'nullable|url',
            'telepon' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'kapasitas' => 'required|integer|min:1',
            'durasi_waktu' => 'required|string',
            'fasilitas' => 'nullable|string',
            'deskripsi_produk' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Gunakan transaction untuk memastikan semua data tersimpan atau rollback
        DB::beginTransaction();
        
        try {
            // Upload gambar
            $imagePath = null;
            if ($request->hasFile('gambar')) {
                $imagePath = $request->file('gambar')->store('tours', 'public');
            }

            // Buat tour baru
            $tour = Tour::create([
                'title' => $request->nama_produk,
                'slug' => $this->generateUniqueSlug($request->nama_produk),
                'description' => $request->deskripsi_produk,
                'address' => $request->alamat,
                'maps_link' => $request->link_maps,
                'phone' => $request->telepon,
                'price' => $request->harga,
                'capacity' => $request->kapasitas,
                'duration' => $request->durasi_waktu,
                'facilities' => $request->fasilitas,
                'main_image' => $imagePath, // Simpan path sebagai string
                'is_active' => true,
                'created_by' => Auth::id(),
            ]);

            // Simpan rute perjalanan
            if ($request->has('rute') && is_array($request->rute)) {
                foreach ($request->rute as $index => $ruteData) {
                    if (isset($ruteData['tempat']) && !empty(trim($ruteData['tempat']))) {
                        TourRoute::create([
                            'tour_id' => $tour->id,
                            'place' => $ruteData['tempat'],
                            'description' => $ruteData['deskripsi'] ?? null,
                            'duration' => $ruteData['durasi'] ?? null,
                            'status' => $this->generateRouteStatus($index, count($request->rute)),
                            'order_index' => $index + 1,
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('produk.index')
                ->with('success', 'Produk tour wisata berhasil ditambahkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Hapus gambar jika upload gagal
            if (isset($imagePath) && $imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            Log::error('Tour Store Error:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
    

            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])
                ->withInput();
        }
    }
    
    // Method untuk menampilkan detail produk
    public function show($slug)
    {
        // Hanya load relasi yang ada
        $product = Tour::where('slug', $slug)->with('routes')->firstOrFail();
        return view('detail-tour', compact('product'));
    }

    // Method untuk menampilkan form edit
    public function edit(Tour $tour)
    {
        // Load hanya relasi routes
        $product = $tour->load('routes');
        return view('edit-tour', compact('product'));
    }

    // Method untuk memperbarui data produk
    public function update(Request $request, Tour $tour)
    {
        // Validasi update (tanpa rute)
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'alamat' => 'required|string',
            'link_maps' => 'nullable|url',
            'telepon' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'kapasitas' => 'required|integer|min:1',
            'durasi_waktu' => 'required|string',
            'fasilitas' => 'nullable|string',
            'deskripsi_produk' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        DB::beginTransaction();

        try {
            $updateData = [
                'title' => $request->nama_produk,
                'description' => $request->deskripsi_produk,
                'address' => $request->alamat,
                'maps_link' => $request->link_maps,
                'phone' => $request->telepon,
                'price' => $request->harga,
                'capacity' => $request->kapasitas,
                'duration' => $request->durasi_waktu,
                'facilities' => $request->fasilitas,
            ];

            // Update slug jika title berubah
            if ($request->nama_produk !== $tour->title) {
                $updateData['slug'] = $this->generateUniqueSlug($request->nama_produk);
            }

            // Handle upload gambar baru
            if ($request->hasFile('gambar')) {
                // Hapus gambar lama
                if ($tour->main_image) {
                    Storage::disk('public')->delete($tour->main_image);
                }
                $updateData['main_image'] = $request->file('gambar')->store('tours', 'public');
            }

            // Update tour
            $tour->update($updateData);

            // Update rute perjalanan jika ada
            if ($request->has('rute') && is_array($request->rute)) {
                // Hapus rute lama
                $tour->routes()->delete();

                $totalRoutes = count($request->rute);
                foreach ($request->rute as $index => $ruteData) {
                    if (isset($ruteData['tempat']) && !empty(trim($ruteData['tempat']))) {
                        $status = $this->generateRouteStatus($index, $totalRoutes);

                        TourRoute::create([
                            'tour_id' => $tour->id,
                            'place' => $ruteData['tempat'],
                            'description' => $ruteData['deskripsi'] ?? null,
                            'duration' => $ruteData['durasi'] ?? null,
                            'status' => $status,
                            'order_index' => $index + 1,
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('produk.show', ['kategori' => 'tour', 'slug' => $tour->slug])
                ->with('success', 'Tour berhasil diupdate!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withErrors(['error' => 'Gagal mengupdate tour: ' . $e->getMessage()])
                ->withInput();
        }
    }

    // Method untuk menghapus produk
    public function destroy(Tour $tour)
    {
        try {
            // Hapus gambar jika ada
            if ($tour->main_image) {
                Storage::disk('public')->delete($tour->main_image);
            }
            
            // Hapus rute perjalanan
            $tour->routes()->delete();
            
            // Hapus tour utama
            $tour->delete();

            return redirect()->route('produk.index')
                ->with('success', 'Produk tour berhasil dihapus!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Gagal menghapus tour: ' . $e->getMessage()]);
        }
    }

    // --- HELPER METHODS ---

    private function generateUniqueSlug($title)
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;
        
        while (Tour::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }

    /**
     * Generate status untuk rute berdasarkan index dan total
     */
    private function generateRouteStatus($index, $total)
    {
        if ($index === 0) {
            return 'Mulai';
        } elseif ($index === $total - 1) {
            return 'Selesai';
        } else {
            return (string) $index;
        }
    }
}