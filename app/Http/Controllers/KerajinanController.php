<?php
// filepath: app/Http/Controllers/KerajinanController.php

namespace App\Http\Controllers;

use App\Models\Kerajinan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KerajinanController extends Controller
{
    public function create()
    {
        return view('tambah-kerajinan');
    }

    public function store(Request $request)
    {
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
        ], [
            'title.required' => 'Nama kerajinan harus diisi',
            'description.required' => 'Deskripsi kerajinan harus diisi',
            'address.required' => 'Alamat workshop harus diisi',
            'phone.required' => 'Nomor telepon harus diisi',
            'material.required' => 'Bahan kerajinan harus diisi',
            'price.required' => 'Harga kerajinan harus diisi',
            'price.numeric' => 'Harga harus berupa angka',
            'price.min' => 'Harga tidak boleh kurang dari 0',
        ]);

        try {
            // Upload image jika ada
            $imagePath = null;
            if ($request->hasFile('main_image')) {
                $imagePath = $request->file('main_image')->store('kerajinans', 'public');
            }

            // Buat kerajinan
            $kerajinan = Kerajinan::create([
                'title' => $request->title,
                'slug' => Str::slug($request->title),
                'description' => $request->description,
                'address' => $request->address,
                'phone' => $request->phone,
                'material' => $request->material,
                'price' => $request->price,
                'maps_link' => $request->maps_link,
                'terms' => $request->terms,
                'facilities' => $request->facilities,
                'main_image' => $imagePath,
                'created_by' => Auth::id(),
            ]);

            return redirect()->route('produk.index')
                ->with('success', 'Produk kerajinan berhasil ditambahkan!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function edit(Kerajinan $kerajinan)
    {
        // Pastikan user hanya bisa edit kerajinan yang dia buat
        if ($kerajinan->created_by !== Auth::id()) {
            return redirect()->route('produk.index')
                ->withErrors(['error' => 'Anda tidak memiliki akses untuk mengedit kerajinan ini.']);
        }

        return view('edit-kerajinan', compact('kerajinan'));
    }

    public function update(Request $request, Kerajinan $kerajinan)
    {
        // Pastikan user hanya bisa update kerajinan yang dia buat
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
                // Hapus image lama jika ada
                if ($kerajinan->main_image) {
                    Storage::disk('public')->delete($kerajinan->main_image);
                }
                $updateData['main_image'] = $request->file('main_image')->store('kerajinans', 'public');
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

    public function destroy(Kerajinan $kerajinan)
    {
        // Pastikan user hanya bisa hapus kerajinan yang dia buat
        if ($kerajinan->created_by !== Auth::id()) {
            return redirect()->route('produk.index')
                ->withErrors(['error' => 'Anda tidak memiliki akses untuk menghapus kerajinan ini.']);
        }

        try {
            // Hapus image jika ada
            if ($kerajinan->main_image) {
                Storage::disk('public')->delete($kerajinan->main_image);
            }

            $kerajinan->delete();

            return redirect()->route('produk.index')
                ->with('success', 'Produk kerajinan berhasil dihapus!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    public function show($slug)
    {
        $kerajinan = Kerajinan::with(['images', 'mainImage'])
            ->where('slug', $slug)
            ->firstOrFail();
            
        return view('detail-kerajinan', compact('product'));
    }
}