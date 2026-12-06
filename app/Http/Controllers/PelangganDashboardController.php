<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class PelangganDashboardController extends Controller
{
    public function index()
    {
        $pelanggan = Auth::user();

        return view('pelanggan.dashboard', compact('pelanggan'));
    }
}
