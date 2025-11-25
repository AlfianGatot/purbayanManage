<?php
// filepath: app/Http/Controllers/TourGuideController.php

namespace App\Http\Controllers;

use App\Models\TourGuide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TourGuideController extends Controller
{
    public function index()
    {
        $tourGuides = TourGuide::where('created_by', Auth::id())->latest()->get();
        return view('tourguide.index', compact('tourGuides'));
    }

    public function create()
    {
        return view('tourguide.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string',
            'operator' => 'required|string',
            'bio' => 'nullable|string',
            'languages' => 'nullable|string',
            'photo_path' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            $photoPath = null;
            if ($request->hasFile('photo_path')) {
                $photoPath = $request->file('photo_path')->store('tourguides', 'public');
            }

            TourGuide::create([
                'name' => $request->name,
                'phone' => $request->phone,
                'operator' => $request->operator,
                'bio' => $request->bio,
                'languages' => $request->languages,
                'photo_path' => $photoPath,
                'status' => 'available',
                'is_active' => true,
                'created_by' => Auth::id(),
            ]);

            return redirect()->route('tourguide.index')
                ->with('success', 'Tour Guide berhasil ditambahkan!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function show(TourGuide $tourguide)
    {
        // Pastikan user hanya bisa lihat tour guide yang dia buat
        if ($tourguide->created_by !== Auth::id()) {
            return redirect()->route('tourguide.index')
                ->withErrors(['error' => 'Anda tidak memiliki akses.']);
        }

        return view('tourguide.show', compact('tourguide'));
    }

    public function edit(TourGuide $tourguide)
    {
        // Pastikan user hanya bisa edit tour guide yang dia buat
        if ($tourguide->created_by !== Auth::id()) {
            return redirect()->route('tourguide.index')
                ->withErrors(['error' => 'Anda tidak memiliki akses.']);
        }

        return view('tourguide.edit', compact('tourguide'));
    }

    public function update(Request $request, TourGuide $tourguide)
    {
        // Pastikan user hanya bisa update tour guide yang dia buat
        if ($tourguide->created_by !== Auth::id()) {
            return redirect()->route('tourguide.index')
                ->withErrors(['error' => 'Anda tidak memiliki akses.']);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string',
            'operator' => 'required|string',
            'bio' => 'nullable|string',
            'languages' => 'nullable|string',
            'photo_path' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            $updateData = $request->only(['name', 'phone', 'operator', 'bio', 'languages']);

            if ($request->hasFile('photo_path')) {
                // Hapus foto lama
                if ($tourguide->photo_path) {
                    Storage::disk('public')->delete($tourguide->photo_path);
                }
                $updateData['photo_path'] = $request->file('photo_path')->store('tourguides', 'public');
            }

            $tourguide->update($updateData);

            return redirect()->route('tourguide.index')
                ->with('success', 'Tour Guide berhasil diupdate!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    public function destroy(TourGuide $tourguide)
    {
        // Pastikan user hanya bisa hapus tour guide yang dia buat
        if ($tourguide->created_by !== Auth::id()) {
            return redirect()->route('tourguide.index')
                ->withErrors(['error' => 'Anda tidak memiliki akses.']);
        }

        try {
            // Hapus foto jika ada
            if ($tourguide->photo_path) {
                Storage::disk('public')->delete($tourguide->photo_path);
            }

            $tourguide->delete();

            return redirect()->route('tourguide.index')
                ->with('success', 'Tour Guide berhasil dihapus!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }
}