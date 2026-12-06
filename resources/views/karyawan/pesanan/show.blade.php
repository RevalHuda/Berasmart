@extends('layouts.karyawan')

@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan Pelanggan')
@section('page-description', 'Informasi lengkap pesanan online pelanggan.')

@section('content')
    @include('dashboard.pesanan.show-content', [
        'indexRoute' => 'karyawan.pesanan.index',
    ])
@endsection
