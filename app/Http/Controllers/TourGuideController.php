<?php
// filepath: app/Http/Controllers/TourGuideController.php

namespace App\Http\Controllers;

use App\Models\TourGuide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TourGuideController extends Controller
{
    public function index()
    {
        $tourGuides = TourGuide::where('created_by', Auth::id())
            ->latest()
            ->get();

        return view('tourguide-index', compact('tourGuides'));
    }

    // Tambah: halaman "Lihat Semua Tour Guide"
    public function all()
    {
        $tourGuides = TourGuide::latest()->get();
        return view('tourguide-all', compact('tourGuides'));
    }

    public function create()
    {
        return view('tambah-tourguide');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'asal_operator'=> 'required|string|max:255',
            'telepon'      => 'required|string|max:20',
            'keahlian'     => 'required|string',
            // Dukung beberapa nama field file agar konsisten dengan view
            'photo_path'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'gambar_muka'  => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $path = null;
        // Terima file dari 'photo_path' atau 'gambar_muka'
        if ($request->hasFile('photo_path')) {
            $path = $request->file('photo_path')->store('tourguide', 'public');
        } elseif ($request->hasFile('gambar_muka')) {
            $path = $request->file('gambar_muka')->store('tourguide', 'public');
        }

        TourGuide::create([
            'nama_lengkap' => $data['nama_lengkap'],
            'slug'         => Str::slug($data['nama_lengkap']).'-'.Str::random(5),
            'asal_operator'=> $data['asal_operator'],
            'telepon'      => $data['telepon'],
            'keahlian'     => $data['keahlian'],
            'gambar_muka'  => $path,
            'is_active'    => 1,
            'created_by'   => Auth::id(),
        ]);

        return redirect()->route('tourguide.index')->with('success', 'Tour Guide berhasil ditambahkan!');
    }

    public function show(TourGuide $tourguide)
    {
        return view('tourguide-show', compact('tourguide')); // jika file Anda show-tourguide.blade.php
    }

    public function edit(TourGuide $tourguide)
    {
        return view('edit-tourguide', compact('tourguide'));
    }

    public function update(Request $request, TourGuide $tourguide)
    {
        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'asal_operator'=> 'required|string|max:255',
            'telepon'      => 'required|string|max:20',
            'keahlian'     => 'required|string',
            // Dukung beberapa nama field file agar konsisten dengan view
            'gambar_profil'=> 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'gambar_muka'  => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status_ketersediaan' => 'nullable|string', // "Tersedia" / "Tidak Tersedia"
        ]);

        // Terima file dari 'gambar_profil' atau 'gambar_muka'
        if ($request->hasFile('gambar_profil')) {
            $tourguide->gambar_muka = $request->file('gambar_profil')->store('tourguide', 'public');
        } elseif ($request->hasFile('gambar_muka')) {
            $tourguide->gambar_muka = $request->file('gambar_muka')->store('tourguide', 'public');
        }

        $tourguide->nama_lengkap = $data['nama_lengkap'];
        $tourguide->asal_operator= $data['asal_operator'];
        $tourguide->telepon      = $data['telepon'];
        $tourguide->keahlian     = $data['keahlian'];
        // map status_ketersediaan ke boolean is_active
        if (isset($data['status_ketersediaan'])) {
            $tourguide->is_active = $data['status_ketersediaan'] === 'Tersedia' ? 1 : 0;
        }

        $tourguide->save();

        return redirect()->route('tourguide.index')->with('success', 'Tour Guide berhasil diupdate!');
    }

    public function destroy(TourGuide $tourguide)
    {
        $tourguide->delete();
        return back()->with('success', 'Tour Guide dihapus.');
    }
}