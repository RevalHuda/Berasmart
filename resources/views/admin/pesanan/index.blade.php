@extends('layouts.owner')

@section('title', 'Pesanan Pelanggan')
@section('page-title', 'Pesanan Pelanggan')

@section('content')
    @include('dashboard.pesanan.index-content', [
        'indexRoute' => 'owner.pesanan.index',
        'detailRoute' => 'owner.pesanan.show',
        'printRoute' => 'owner.pesanan.cetak',
    ])
@endsection
