<?php

namespace App\Http\Controllers;

use App\Models\RumahSakit;
use App\Models\Pasien;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRumahSakit = RumahSakit::count();
        $totalPasien = Pasien::count();

        return view('dashboard', compact('totalRumahSakit', 'totalPasien'));
    }
}
