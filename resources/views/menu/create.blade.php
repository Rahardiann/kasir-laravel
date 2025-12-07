@extends('layouts.app')

@section('content')
<div class="flex justify-center mt-10">
    <div class="bg-green-50 shadow-lg rounded-2xl p-8 w-full max-w-4xl">
        <h3 class="text-2xl font-bold text-green-700 mb-6 text-center">Tambah Menu</h3>

        <form action="{{ route('menu.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-green-700 font-semibold mb-1">Nama Menu</label>
                <input type="text" name="name" class="w-full border border-green-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-green-400" required>
            </div>

            <div class="mb-4">
                <label class="block text-green-700 font-semibold mb-1">Harga</label>
                <input type="number" name="price" class="w-full border border-green-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-green-400" required>
            </div>

            <div class="mb-4">
                <label class="block text-green-700 font-semibold mb-1">Deskripsi</label>
                <textarea name="description" class="w-full border border-green-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-green-400"></textarea>
            </div>

            {{-- Dropdown Kategori --}}
            <div class="mb-4">
                <label class="block text-green-700 font-semibold mb-1">Kategori</label>
                <select 
                    name="category" 
                    class="w-full border border-green-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-green-400" 
                    required
                >
                    <option value="" disabled selected>Pilih kategori</option>
                    <option value="food">Makanan</option>
                    <option value="drink">Minuman</option>
                </select>
            </div>

            <div class="mt-6 text-center">
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-6 rounded-lg shadow">
                    Simpan Menu
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
