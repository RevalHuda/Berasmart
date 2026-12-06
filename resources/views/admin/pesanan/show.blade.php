@extends('layouts.owner')

@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan Pelanggan')

@section('content')
    @include('dashboard.pesanan.show-content', [
        'indexRoute' => 'owner.pesanan.index',
    ])
@endsection
