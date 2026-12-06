<?php

namespace App\Http\Controllers;

use App\Models\PergerakanStok;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class PergerakanStokController extends Controller
{
    public function index(): View
    {
        $pergerakanStoks = PergerakanStok::with([
            'produk:id,nama_produk',
            'pengguna:id,name',
        ])
            ->latest('created_at')
            ->latest('id')
            ->paginate(25);

        return view('pergerakan-stok.index', compact('pergerakanStoks'));
    }

    public function karyawanIndex(): View
    {
        $user = Auth::user();
        abort_unless(Auth::check() && $user instanceof User && $user->isKaryawanToko(), 403);

        $pergerakanStoks = PergerakanStok::with([
            'produk:id,nama_produk',
            'pengguna:id,name',
        ])
            ->latest('created_at')
            ->latest('id')
            ->paginate(25);

        return view('karyawan.stok.index', compact('pergerakanStoks'));
    }
}
