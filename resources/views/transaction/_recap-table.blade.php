<div class="mb-6 p-4 border rounded">
    <h3 class="text-md font-semibold mb-2">{{ $title }}</h3>

    @php
        // Total harga SEMUA transaksi (apa pun itemnya) dalam kategori ini
        $totalKategori = 0;

        foreach ($transactions as $trx) {
            foreach ($trx->items as $it) {
                if ($it->menu->category === $category) {
                    $totalKategori += $it->subtotal;
                }
            }
        }
    @endphp

    @if ($transactions->count() > 0)
        <table class="w-full border-collapse table-auto text-sm">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2 text-left">Nama Menu</th>
                    <th class="border p-2 text-center">Qty</th>
                    <th class="border p-2 text-right">Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @php $hasData = false; @endphp

                @foreach ($transactions as $trx)
                    @foreach ($trx->items as $it)
                        @if ($it->menu->category === $category)
                            @php $hasData = true; @endphp
                            <tr>
                                <td class="border p-2">{{ $it->menu->name }}</td>
                                <td class="border p-2 text-center">{{ $it->quantity }}</td>
                                <td class="border p-2 text-right">
                                    Rp {{ number_format($it->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endif
                    @endforeach
                @endforeach

                {{-- TOTAL KATEGORI --}}
                @if ($hasData)
                    <tr class="bg-gray-200 font-bold">
                        <td class="border p-2 text-left" colspan="2">
                            TOTAL {{ strtoupper($category) }}
                        </td>
                        <td class="border p-2 text-right">
                            Rp {{ number_format($totalKategori, 0, ',', '.') }}
                        </td>
                    </tr>
                @endif

            </tbody>
        </table>

        @if (!$hasData)
            <p class="text-gray-500 mt-2">Tidak ada data.</p>
        @endif

    @else
        <p class="text-gray-500">Tidak ada data.</p>
    @endif
</div>
