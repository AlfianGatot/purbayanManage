<?php
// filepath: app/Http/Controllers/KulinerController.php

namespace App\Http\Controllers;

use App\Models\Kuliner;
use App\Models\KulinerMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class KulinerController extends Controller
{
    public function create()
    {
        return view('tambah-kuliner');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_restoran' => 'required|string|max:255',
            'alamat' => 'required|string',
            'link_maps' => 'nullable|url',
            'telepon' => 'nullable|string|max:20',
            'range_harga' => 'nullable|string|max:255',
            'fasilitas' => 'nullable|string',
            'deskripsi_restoran' => 'required|string',
            'kategori_menu' => 'required|in:Makanan,Minuman',
            'nama_menu' => 'required|string|max:255',
            'deskripsi_menu' => 'required|string',
            'gambar_restoran' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar_menu' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            // Upload gambar restoran
            $gambarRestoranPath = null;
            if ($request->hasFile('gambar_restoran')) {
                $gambarRestoranPath = $request->file('gambar_restoran')->store('kuliners/restoran', 'public');
            }

            // Upload gambar menu (DEFINE variabel sebelum dipakai)
            $gambarMenuPath = null;
            if ($request->hasFile('gambar_menu')) {
                $gambarMenuPath = $request->file('gambar_menu')->store('kuliners/menu', 'public');
            }

            // Simpan data kuliner
            $kuliner = Kuliner::create([
                'nama_restoran'       => $request->nama_restoran,
                'alamat'              => $request->alamat,
                'link_maps'           => $request->link_maps,
                'telepon'             => $request->telepon,
                'range_harga'         => $request->range_harga,
                'fasilitas'           => $request->fasilitas,
                'deskripsi_restoran'  => $request->deskripsi_restoran,
                'gambar_restoran'     => $gambarRestoranPath,
                'slug'                => Str::slug($request->nama_restoran) . '-' . Str::random(6),
                'created_by'          => Auth::id(),
            ]);

            // Simpan data menu
            KulinerMenu::create([
                'kuliner_id' => $kuliner->id,
                'kategori_menu' => $request->kategori_menu,
                'nama_menu' => $request->nama_menu,
                'deskripsi_menu' => $request->deskripsi_menu,
                'gambar_menu' => $gambarMenuPath, // sudah didefinisikan
            ]);

            return redirect()->route('produk.index')->with('success', 'Produk kuliner berhasil ditambahkan!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    public function show(Kuliner $kuliner)
    {
        $kuliner->load('menus');
        return view('detail-kuliner', compact('kuliner'));
    }

    public function edit(Kuliner $kuliner)
    {
        $kuliner->load('menus');
        return view('edit-kuliner', compact('kuliner'));
    }

    public function update(Request $request, Kuliner $kuliner)
    {
        $request->validate([
            'nama_restoran' => 'required|string|max:255',
            'alamat' => 'required|string',
            'link_maps' => 'nullable|url',
            'telepon' => 'nullable|string|max:20',
            'range_harga' => 'nullable|string|max:255',
            'fasilitas' => 'nullable|string',
            'deskripsi_restoran' => 'required|string',
            'gambar_restoran' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'menus.*.kategori_menu' => 'required|in:Makanan,Minuman',
            'menus.*.nama_menu' => 'required|string|max:255',
            'menus.*.deskripsi_menu' => 'required|string',
            'menus.*.gambar_menu' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            // Update data kuliner
            $data = $request->only([
                'nama_restoran', 'alamat', 'link_maps', 'telepon', 
                'range_harga', 'fasilitas', 'deskripsi_restoran'
            ]);

            // Update gambar restoran jika ada
            if ($request->hasFile('gambar_restoran')) {
                // Hapus gambar lama
                if ($kuliner->gambar_restoran) {
                    Storage::disk('public')->delete($kuliner->gambar_restoran);
                }
                $data['gambar_restoran'] = $request->file('gambar_restoran')->store('kuliners/restoran', 'public');
            }

            $kuliner->update($data);

            // Update menu jika ada
            if ($request->has('menus')) {
                foreach ($request->menus as $index => $menuData) {
                    if (isset($menuData['id'])) {
                        $menu = KulinerMenu::find($menuData['id']);
                        if ($menu) {
                            $updateMenuData = [
                                'kategori_menu' => $menuData['kategori_menu'],
                                'nama_menu' => $menuData['nama_menu'],
                                'deskripsi_menu' => $menuData['deskripsi_menu'],
                            ];

                            // Update gambar menu jika ada
                            if (isset($menuData['gambar_menu']) && $request->hasFile("menus.{$index}.gambar_menu")) {
                                // Hapus gambar lama
                                if ($menu->gambar_menu) {
                                    Storage::disk('public')->delete($menu->gambar_menu);
                                }
                                $updateMenuData['gambar_menu'] = $request->file("menus.{$index}.gambar_menu")->store('kuliners/menu', 'public');
                            }

                            $menu->update($updateMenuData);
                        }
                    }
                }
            }

            return redirect()->route('kuliner.show', $kuliner->slug)->with('success', 'Produk kuliner berhasil diperbarui!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(Kuliner $kuliner)
    {
        // Hapus gambar restoran
        if ($kuliner->gambar_restoran) {
            Storage::disk('public')->delete($kuliner->gambar_restoran);
        }

        // Hapus gambar menu
        foreach ($kuliner->menus as $menu) {
            if ($menu->gambar_menu) {
                Storage::disk('public')->delete($menu->gambar_menu);
            }
        }

        $kuliner->delete();

        return redirect()->route('produk.index')->with('success', 'Produk kuliner berhasil dihapus!');
    }
}