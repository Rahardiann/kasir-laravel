@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-lg font-bold mb-4">Rekap Penjualan Harian - {{ $today->format('d M Y') }}</h2>

    {{-- Kasir --}}
    @include('transaction._recap-table', [
        'transactions' => $transactionsKasir,
        'title' => 'Makanan - Kasir',
        'category' => 'food'
    ])

    @include('transaction._recap-table', [
        'transactions' => $transactionsKasir,
        'title' => 'Minuman - Kasir',
        'category' => 'drink'
    ])

    {{-- Tenant --}}
    @include('transaction._recap-table', [
        'transactions' => $transactionsTenant,
        'title' => 'Makanan - Tenant',
        'category' => 'food'
    ])

    @include('transaction._recap-table', [
        'transactions' => $transactionsTenant,
        'title' => 'Minuman - Tenant',
        'category' => 'drink'
    ])

    <div class="mt-6 text-center">
        <button onclick="window.print()" class="bg-green-500 text-white px-4 py-2 rounded">Cetak Rekap</button>
    </div>
</div>
@endsection
