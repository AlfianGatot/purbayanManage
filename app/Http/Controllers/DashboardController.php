<?php
// filepath: app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Tour;
use App\Models\Kuliner;
use App\Models\Event;
use App\Models\Kerajinan;
use App\Models\TourGuide;

class DashboardController extends Controller
{
    public function index()
    {
        $uid = Auth::id();

        // Total produk milik user login
        $totalProduk = Tour::where('created_by', $uid)->count()
            + Kuliner::where('created_by', $uid)->count()
            + Event::where('created_by', $uid)->count()
            + Kerajinan::where('created_by', $uid)->count();

        // Tour Guide Tersedia milik user login
        $tourGuideTersedia = TourGuide::where('created_by', $uid)
            ->where('is_active', 1)
            ->count();

        return view('dashboard', [
            'totalProduk' => $totalProduk,
            'tourGuideTersedia' => $tourGuideTersedia,
        ]);
    }
}