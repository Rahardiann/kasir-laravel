@extends('layouts.app')

@section('content')
<div class="print-area max-w-md mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-lg font-bold mb-4">Nota Transaksi #{{ $transaction->id }}</h2>

    <p><strong>Nomor Meja:</strong> {{ $transaction->table_number ?? '-' }}</p>
    <p><strong>Payment Place:</strong> {{ ucfirst($transaction->payment_place) }}</p>
    <p><strong>Tipe Pesanan:</strong> {{ str_replace('_', ' ', $transaction->order_type) }}</p>

    <table class="w-full border mt-4">
        <thead>
            <tr class="bg-gray-100">
                <th class="border px-2 py-1">Menu</th>
                <th class="border px-2 py-1">Qty</th>
                <th class="border px-2 py-1">Harga</th>
                <th class="border px-2 py-1">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->items as $item)
            <tr>
                <td class="border px-2 py-1">{{ $item->menu->name }}</td>
                <td class="border px-2 py-1 text-center">{{ $item->quantity }}</td>
                <td class="border px-2 py-1 text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="border px-2 py-1 text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4 text-right">
        <strong>Total: Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</strong>
    </div>

    <div class="mt-6 text-center">
        <button onclick="window.print()" class="bg-green-500 text-white px-4 py-2 rounded">Cetak Nota</button>
    </div>
</div>
@endsection
