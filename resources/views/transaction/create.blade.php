@extends('layouts.app')

@section('content')
<div class="flex justify-center mt-10">
  <div class="bg-green-50 shadow-lg rounded-2xl p-8 w-full max-w-4xl">
      <h3 class="text-2xl font-bold text-green-700 mb-6 text-center">Tambah Transaksi</h3>

      <form action="{{ route('transaction.store') }}" method="POST">
          @csrf

          <div class="mb-4">
              <label class="block text-green-700 font-semibold mb-1">Nomor Meja</label>
              <input type="text" name="table_number" class="w-full border border-green-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-green-400">
          </div>

          <div class="mb-4">
              <label class="block text-green-700 font-semibold mb-1">Tempat Pembayaran</label>
              <select name="payment_place" class="w-full border border-green-300 rounded-lg p-2 focus:ring-2 focus:ring-green-400">
                  <option value="kasir">Kasir</option>
                  <option value="tenant">Tenant</option>
              </select>
          </div>

          <div class="mb-4">
              <label class="block text-green-700 font-semibold mb-1">Tipe Pesanan</label>
              <select name="order_type" class="w-full border border-green-300 rounded-lg p-2 focus:ring-2 focus:ring-green-400">
                  <option value="dine_in">Dine In</option>
                  <option value="take_away">Take Away</option>
              </select>
          </div>

          <div id="menu-list" class="space-y-3">
              <label class="block text-green-700 font-semibold mb-2">Pilih Menu</label>
              <div class="flex gap-3">
                  <select name="menus[]" class="menu-select w-2/3 border border-green-300 rounded-lg p-2">
    @foreach($menus as $menu)
        <option value="{{ $menu->id }}">{{ $menu->name }} - Rp {{ number_format($menu->price,0,',','.') }}</option>
    @endforeach
</select>

                  <input type="number" name="quantities[]" min="1" value="1" class="w-1/3 border border-green-300 rounded-lg p-2">
              </div>
          </div>

          <button type="button" id="add-menu" class="mt-3 text-green-600 font-semibold">+ Tambah Menu</button>

          <div class="mt-6 text-center">
              <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-6 rounded-lg shadow">
                  Simpan Transaksi
              </button>
          </div>
      </form>
  </div>
</div>

<script>
document.getElementById('add-menu').addEventListener('click', function() {
    const container = document.getElementById('menu-list');
    const newMenu = container.children[1].cloneNode(true);
    
    // Reset nilai input baru
    newMenu.querySelector('select').value = '';
    newMenu.querySelector('input[type="number"]').value = 1;
    
    container.appendChild(newMenu);
    
    // Inisialisasi ulang Tom Select di select baru
    new TomSelect(newMenu.querySelector('.menu-select'));
});

// Inisialisasi awal untuk menu pertama
document.querySelectorAll('.menu-select').forEach(function(el) {
    new TomSelect(el);
});
</script>


<script>
document.getElementById('add-menu').addEventListener('click', function() {
    const container = document.getElementById('menu-list');
    const newMenu = container.children[1].cloneNode(true);
    container.appendChild(newMenu);
});
</script>
@endsection
