<?php
// filepath: app/Http/Controllers/KerajinanController.php

namespace App\Http\Controllers;

use App\Models\Kerajinan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class KerajinanController extends Controller
{
    public function create()
    {
        return view('tambah-kerajinan');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_produk'      => 'required|string|max:255',
            'alamat'           => 'required|string',
            'link_maps'        => 'nullable|url|max:255',
            'telepon'          => 'required|string|max:20',
            'material'         => 'required|string|max:255',
            'price'            => 'required|numeric|min:0',
            'ketentuan'        => 'nullable|string',
            'fasilitas'        => 'nullable|string',
            'deskripsi_produk' => 'required|string',
            'gambar'           => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $base = Str::slug($data['nama_produk']);
        $slug = $base;
        $i = 2;
        while (Kerajinan::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        $path = $request->file('gambar')->store('kerajinan', 'public'); // konsisten: 'kerajinan'

        Kerajinan::create([
            'title'       => $data['nama_produk'],
            'slug'        => $slug,
            'description' => $data['deskripsi_produk'],
            'address'     => $data['alamat'],
            'phone'       => $data['telepon'],
            'material'    => $data['material'],
            'price'       => $data['price'],
            'maps_link'   => $data['link_maps'] ?? null,
            'terms'       => $data['ketentuan'] ?? null,
            'facilities'  => $data['fasilitas'] ?? null,
            'main_image'  => $path,
            'created_by'  => Auth::id(),
        ]);

        return redirect()->route('kategori')->with('success', 'Produk kerajinan ditambahkan.');
    }

    public function show(string $slug)
    {
        $kerajinan = Kerajinan::where('slug', $slug)->firstOrFail();
        return view('detail-kerajinan', compact('kerajinan'));
    }

    public function edit(string $slug)
    {
        $kerajinan = Kerajinan::where('slug', $slug)->firstOrFail();
        return view('edit-kerajinan', compact('kerajinan'));
    }

    // update & destroy juga terima $slug
    public function update(Request $request, string $slug)
    {
        $kerajinan = Kerajinan::where('slug', $slug)->firstOrFail();
        if ($kerajinan->created_by !== Auth::id()) {
            return redirect()->route('produk.index')
                ->withErrors(['error' => 'Anda tidak memiliki akses untuk mengupdate kerajinan ini.']);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'address' => 'required|string',
            'phone' => 'required|string',
            'material' => 'required|string',
            'price' => 'required|numeric|min:0',
            'maps_link' => 'nullable|url',
            'terms' => 'nullable|string',
            'facilities' => 'nullable|string',
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            $updateData = $request->only([
                'title', 'description', 'address', 'phone', 'material',
                'price', 'maps_link', 'terms', 'facilities'
            ]);

            // Update slug jika title berubah
            if ($request->title !== $kerajinan->title) {
                $updateData['slug'] = Str::slug($request->title);
            }

            // Upload image baru jika ada
            if ($request->hasFile('main_image')) {
                if ($kerajinan->main_image) {
                    Storage::disk('public')->delete($kerajinan->main_image);
                }
                $updateData['main_image'] = $request->file('main_image')->store('kerajinan', 'public'); // konsisten
            }

            $kerajinan->update($updateData);

            return redirect()->route('produk.index')
                ->with('success', 'Produk kerajinan berhasil diupdate!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function destroy(string $slug)
    {
        $kerajinan = Kerajinan::where('slug', $slug)->firstOrFail();
        $kerajinan->delete();
        return back()->with('success', 'Produk dihapus.');
    }
}