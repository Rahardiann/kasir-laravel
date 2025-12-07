@extends('layouts.app')

@section('content')
<div class="flex justify-center mt-10">
    <div class="bg-green-50 shadow-lg rounded-2xl p-8 w-full max-w-6xl">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-2xl font-bold text-green-700">Daftar Transaksi</h3>
            <div class="flex gap-2">
                <a href="{{ route('transaction.create') }}" class="bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-4 rounded-lg shadow">
                    + Tambah Transaksi
                </a>
                <a href="{{ route('transaction.recap') }}" target="_blank" class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded-lg shadow">
                    Cetak Rekap Harian
                </a>
            </div>
        </div>

        <!-- Pesan sukses -->
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tabel transaksi -->
        <div class="overflow-x-auto">
            <table class="min-w-full border border-green-200 rounded-lg">
               <thead class="bg-green-200 text-green-900">
    <tr>
        <th class="py-2 px-4 border">No</th>
        <th class="py-2 px-4 border">Nomor Meja</th>
        <th class="py-2 px-4 border">Tempat Pembayaran</th>
        <th class="py-2 px-4 border">Tipe Pesanan</th>
        <th class="py-2 px-4 border">Daftar Menu</th>
        <th class="py-2 px-4 border">Total Harga</th>
        <th class="py-2 px-4 border">Status</th>
        <th class="py-2 px-4 border">Nota</th>     <!-- Kolom baru -->
        <th class="py-2 px-4 border">Aksi</th>
    </tr>
</thead>

                <tbody>
                    @forelse($transactions as $index => $transaction)
                        <tr class="hover:bg-green-100">
                            <td class="py-2 px-4 border text-center">{{ $index + 1 }}</td>
                            <td class="py-2 px-4 border text-center">{{ $transaction->table_number ?? '-' }}</td>
                            <td class="py-2 px-4 border text-center capitalize">{{ $transaction->payment_place }}</td>
                            <td class="py-2 px-4 border text-center capitalize">
                                {{ str_replace('_', ' ', $transaction->order_type) }}
                            </td>
                            <td class="py-2 px-4 border">
                                <ul class="list-disc list-inside text-sm">
                                    @foreach($transaction->items as $item)
                                        <li>{{ $item->menu->name }} (x{{ $item->quantity }})</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="py-2 px-4 border text-right">
                                Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
                            </td>
                            <td class="py-2 px-4 border text-center">
                                @if($transaction->status_paid)
                                    <span class="text-green-600 font-semibold">Lunas</span>
                                @else
                                    <span class="text-red-500 font-semibold">Belum Lunas</span>
                                @endif
                            </td>
                           <td class="py-2 px-4 border text-center">
    <a href="{{ route('transaction.print', $transaction->id) }}" target="_blank" class="bg-yellow-500 hover:bg-yellow-600 text-white text-sm px-3 py-1 rounded-lg">
        CetakNota
    </a>
</td>

<td class="py-2 px-4 border text-center space-x-2">
    @if(!$transaction->status_paid)
        <form action="{{ route('transaction.updateStatus', $transaction->id) }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white text-sm px-3 py-1 rounded-lg">
                Belum/Sudah
            </button>
        </form>
    @endif

    <form action="{{ route('transaction.destroy', $transaction->id) }}" method="POST" class="inline">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('Yakin ingin menghapus transaksi ini?')" class="bg-red-500 hover:bg-red-600 text-white text-sm px-3 py-1 rounded-lg">
            Hapus
        </button>
    </form>
</td>


                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-gray-500">Belum ada transaksi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
