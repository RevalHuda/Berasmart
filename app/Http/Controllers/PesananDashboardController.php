<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\User;
use App\Services\WhatsAppOrderLinkService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananDashboardController extends Controller
{
    public function ownerIndex(Request $request): View
    {
        abort_unless(Auth::check() && Auth::user()->isOwner(), 403);

        return $this->index($request, 'admin.pesanan.index', 'owner.pesanan.show');
    }

    public function ownerShow(Pesanan $pesanan, WhatsAppOrderLinkService $whatsAppLinks): View
    {
        $user = Auth::user();
        abort_unless($user instanceof User && $user->isOwner(), 403);

        return $this->show(
            $pesanan,
            'admin.pesanan.show',
            'owner.pesanan.index',
            $whatsAppLinks,
            $user,
        );
    }

    public function ownerCetak(Pesanan $pesanan): View
    {
        $user = Auth::user();
        abort_unless($user instanceof User && $user->isOwner(), 403);

        return $this->receipt($pesanan, 'owner.pesanan.index');
    }

    public function karyawanIndex(Request $request): View
    {
        abort_unless(Auth::check() && Auth::user()->isKaryawanToko(), 403);

        return $this->index($request, 'karyawan.pesanan.index', 'karyawan.pesanan.show');
    }

    public function karyawanShow(Pesanan $pesanan, WhatsAppOrderLinkService $whatsAppLinks): View
    {
        $user = Auth::user();
        abort_unless($user instanceof User && $user->isKaryawanToko(), 403);

        return $this->show(
            $pesanan,
            'karyawan.pesanan.show',
            'karyawan.pesanan.index',
            $whatsAppLinks,
            $user,
        );
    }

    public function karyawanCetak(Pesanan $pesanan): View
    {
        $user = Auth::user();
        abort_unless($user instanceof User && $user->isKaryawanToko(), 403);

        return $this->receipt($pesanan, 'karyawan.pesanan.index');
    }

    private function receipt(Pesanan $pesanan, string $indexRoute): View
    {
        $pesanan->load([
            'pelanggan:id,name',
            'items:id,pesanan_id,nama_produk,berat_kg,jumlah,harga_satuan,subtotal',
        ]);

        return view('pesanan.cetak-online', compact('pesanan', 'indexRoute'));
    }

    private function index(Request $request, string $view, string $detailRoute): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'max:40'],
            'payment_status' => ['nullable', 'string', 'max:50'],
        ]);
        $search = trim($filters['q'] ?? '');

        $pesanans = Pesanan::query()
            ->with([
                'pelanggan:id,name,email',
                'items:id,pesanan_id,nama_produk,berat_kg,jumlah,harga_satuan,subtotal',
            ])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('kode_pesanan', 'like', '%'.$search.'%')
                        ->orWhereHas('pelanggan', function ($query) use ($search): void {
                            $query->where('name', 'like', '%'.$search.'%');
                        });
                });
            })
            ->when(
                filled($filters['status'] ?? null),
                fn ($query) => $query->where('status', $filters['status']),
            )
            ->when(
                filled($filters['payment_status'] ?? null),
                fn ($query) => $query->where('payment_status', $filters['payment_status']),
            )
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $statuses = Pesanan::query()
            ->select('status')
            ->distinct()
            ->orderBy('status')
            ->pluck('status');
        $paymentStatuses = Pesanan::query()
            ->whereNotNull('payment_status')
            ->select('payment_status')
            ->distinct()
            ->orderBy('payment_status')
            ->pluck('payment_status');

        return view($view, compact('pesanans', 'detailRoute', 'filters', 'statuses', 'paymentStatuses'));
    }

    private function show(
        Pesanan $pesanan,
        string $view,
        string $indexRoute,
        WhatsAppOrderLinkService $whatsAppLinks,
        User $user,
    ): View {
        $pesanan->load([
            'pelanggan:id,name,email',
            'items:id,pesanan_id,produk_id,nama_produk,berat_kg,jumlah,harga_satuan,subtotal',
        ]);
        $whatsappLinks = $whatsAppLinks->linksFor($pesanan, $user);

        return view($view, compact('pesanan', 'indexRoute', 'whatsappLinks'));
    }
}
