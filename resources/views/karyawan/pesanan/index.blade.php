@extends('layouts.karyawan')

@section('title', 'Pesanan Pelanggan')
@section('page-title', 'Pesanan Pelanggan')
@section('page-description', 'Pantau dan tinjau pesanan online pelanggan.')

@section('content')
    @include('dashboard.pesanan.index-content', [
        'indexRoute' => 'karyawan.pesanan.index',
        'detailRoute' => 'karyawan.pesanan.show',
        'printRoute' => 'karyawan.pesanan.cetak',
    ])
@endsection
