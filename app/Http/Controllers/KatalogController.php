<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nama_produk', 'like', '%'.$cari.'%')
                    ->orWhere('jenis_beras', 'like', '%'.$cari.'%')
                    ->orWhere('deskripsi', 'like', '%'.$cari.'%');
            });
        }

        if ($request->filled('jenis_beras')) {
            $query->where('jenis_beras', $request->jenis_beras);
        }

        $produk = $query->orderBy('nama_produk')->get();

        $jenisBeras = Produk::query()
            ->whereNotNull('jenis_beras')
            ->where('jenis_beras', '!=', '')
            ->distinct()
            ->orderBy('jenis_beras')
            ->pluck('jenis_beras');

        return view('katalog.index', compact(
            'produk',
            'jenisBeras'
        ));
    }

    public function show(Produk $produk)
    {
        return view('katalog.show', compact('produk'));
    }
}
