<?php
// filepath: app/Http/Controllers/EventController.php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EventController extends Controller
{
    public function create()
    {
        return view('tambah-event');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'address' => 'required|string',
            'phone' => 'required|string',
            'venue' => 'required|string',
            'organizer' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'required',
            'ticket_price' => 'required|numeric|min:0',
            'maps_link' => 'nullable|url',
            'terms' => 'nullable|string',
            'facilities' => 'nullable|string',
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'title.required' => 'Nama event harus diisi',
            'description.required' => 'Deskripsi event harus diisi',
            'address.required' => 'Alamat event harus diisi',
            'phone.required' => 'Nomor telepon harus diisi',
            'venue.required' => 'Tempat event harus diisi',
            'organizer.required' => 'Penyelenggara harus diisi',
            'start_date.required' => 'Tanggal mulai harus diisi',
            'end_date.required' => 'Tanggal selesai harus diisi',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai',
            'start_time.required' => 'Waktu mulai harus diisi',
            'ticket_price.required' => 'Harga tiket harus diisi',
            'ticket_price.numeric' => 'Harga tiket harus berupa angka',
        ]);

        try {
            $imagePath = null;
            if ($request->hasFile('main_image')) {
                $imagePath = $request->file('main_image')->store('events', 'public');
            }

            $event = Event::create([
                'title' => $request->title,
                'slug' => Str::slug($request->title),
                'description' => $request->description,
                'address' => $request->address,
                'phone' => $request->phone,
                'venue' => $request->venue,
                'organizer' => $request->organizer,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'start_time' => $request->start_time,
                'ticket_price' => $request->ticket_price,
                'maps_link' => $request->maps_link,
                'terms' => $request->terms,
                'facilities' => $request->facilities,
                'main_image' => $imagePath,
                'is_active' => true,
                'created_by' => Auth::id(),
            ]);

            return redirect()->route('produk.index')
                ->with('success', 'Event berhasil ditambahkan!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function show($slug)
    {
        $product = Event::where('slug', $slug)->with(['mainImage', 'images'])->firstOrFail();
        return view('detail-event', compact('product'));
    }

    // Update method edit untuk menggunakan slug bukan ID
    public function edit(Event $event)
    {
        // Pastikan user hanya bisa edit event yang dia buat
        if ($event->created_by !== Auth::id()) {
            return redirect()->route('produk.index')
                ->withErrors(['error' => 'Anda tidak memiliki akses untuk mengedit event ini.']);
        }

        // Load relasi yang diperlukan
        $event = $event->load(['mainImage', 'images']);
        return view('edit-event', compact('event'));
    }

    // Update method update untuk menggunakan model binding
    public function update(Request $request, Event $event)
    {
        // Pastikan user hanya bisa update event yang dia buat
        if ($event->created_by !== Auth::id()) {
            return redirect()->route('produk.index')
                ->withErrors(['error' => 'Anda tidak memiliki akses untuk mengupdate event ini.']);
        }

        // Validasi
        $request->validate([
            'title' => 'required|string|max:255',
            'address' => 'required|string',
            'maps_link' => 'nullable|url',
            'phone' => 'required|string',
            'venue' => 'required|string',
            'organizer' => 'required|string',
            'ticket_price' => 'required|numeric|min:0',
            'terms' => 'nullable|string',
            'facilities' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'required',
            'description' => 'required|string',
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'title.required' => 'Nama event harus diisi',
            'address.required' => 'Alamat harus diisi',
            'phone.required' => 'Nomor telepon harus diisi',
            'venue.required' => 'Tempat event harus diisi',
            'organizer.required' => 'Penyelenggara harus diisi',
            'ticket_price.required' => 'Harga tiket harus diisi',
            'start_date.required' => 'Tanggal mulai harus diisi',
            'end_date.required' => 'Tanggal selesai harus diisi',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai',
            'start_time.required' => 'Waktu mulai harus diisi',
            'description.required' => 'Deskripsi harus diisi',
        ]);

        DB::beginTransaction();

        try {
            $updateData = [
                'title' => $request->title,
                'address' => $request->address,
                'maps_link' => $request->maps_link,
                'phone' => $request->phone,
                'venue' => $request->venue,
                'organizer' => $request->organizer,
                'ticket_price' => $request->ticket_price,
                'terms' => $request->terms,
                'facilities' => $request->facilities,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'start_time' => $request->start_time,
                'description' => $request->description,
            ];

            // Update slug jika title berubah
            if ($request->title !== $event->title) {
                $updateData['slug'] = $this->generateUniqueSlug($request->title);
            }

            // Handle upload gambar utama
            if ($request->hasFile('main_image')) {
                // Hapus gambar lama jika ada
                if ($event->main_image) {
                    Storage::disk('public')->delete($event->main_image);
                }
                $updateData['main_image'] = $request->file('main_image')->store('events', 'public');
            }

            // Update event
            $event->update($updateData);

            DB::commit();

            return redirect()->route('produk.show', ['kategori' => 'event', 'slug' => $event->slug])
                ->with('success', 'Event berhasil diupdate!');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Event Update Error:', ['error' => $e->getMessage()]);

            return redirect()->back()
                ->withErrors(['error' => 'Gagal mengupdate event: ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function destroy(Event $event)
    {
        try {
            // Hapus gambar jika ada
            if ($event->main_image) {
                Storage::disk('public')->delete($event->main_image);
            }
            
            // Hapus relasi images jika ada
            if ($event->images) {
                foreach ($event->images as $image) {
                    Storage::disk('public')->delete($image->file_path);
                    $image->delete();
                }
            }
            
            // Hapus event utama
            $event->delete();

            return redirect()->route('produk.index')
                ->with('success', 'Event berhasil dihapus!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Gagal menghapus event: ' . $e->getMessage()]);
        }
    }

    private function generateUniqueSlug($title)
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;
        
        while (Event::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
}