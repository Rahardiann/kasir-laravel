@extends('layouts.app')

@section('content')
<div class="flex justify-center items-center min-h-screen bg-green-50">
  <div class="bg-white shadow-2xl rounded-2xl p-10 w-full max-w-5xl border border-green-200">
      <!-- HEADER -->
      <div class="flex justify-between items-center mb-8 border-b pb-4">
          <h3 class="text-5xl font-extrabold text-green-700 tracking-wide flex items-center gap-3">
              🍽️ <span>Daftar Menu</span>
          </h3>
          <a href="{{ route('menu.create') }}"
             class="bg-green-500 hover:bg-green-600 text-white font-semibold py-3 px-6 rounded-lg shadow-md transition duration-200 ease-in-out transform hover:scale-105 flex items-center gap-2">
              <!-- Ikon tambah -->
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                   viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 4v16m8-8H4" />
              </svg>
              Tambah Menu
          </a>
      </div>

      <!-- TABEL MENU -->
      <div class="flex justify-center">
        <table class="min-w-[70%] border border-green-300 rounded-lg overflow-hidden text-lg text-center">
            <thead class="bg-green-200">
                <tr>
                    <th class="py-4 px-6 text-green-900 font-semibold uppercase tracking-wide">Nama</th>
                    <th class="py-4 px-6 text-green-900 font-semibold uppercase tracking-wide">Harga</th>
                    <th class="py-4 px-6 text-green-900 font-semibold uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-green-200">
                @forelse($menus as $menu)
                    <tr class="hover:bg-green-50 transition duration-150">
                        <td class="py-4 px-6 text-gray-800 font-medium">{{ $menu->name }}</td>
                        <td class="py-4 px-6 text-gray-800 font-medium">
                            Rp {{ number_format($menu->price, 2, ',', '.') }}
                        </td>
                        <td class="py-4 px-6 flex justify-center space-x-4">
                            <!-- Tombol Edit -->
                            <a href="{{ route('menu.edit', $menu) }}" 
                               class="bg-green-500 hover:bg-green-600 text-red-500 font-semibold py-2 px-5 rounded-lg shadow-md transition flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L7.5 21H3v-4.5L16.732 3.732z" />
                                </svg>
                                Edit
                            </a>

                            <!-- Tombol Hapus -->
                            <form action="{{ route('menu.destroy', $menu) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="bg-red-500 hover:bg-red-600 text-black font-semibold py-2 px-5 rounded-lg shadow-md transition flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-6 text-center text-gray-500 italic text-lg">
                            Belum ada menu ditambahkan 🍃
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
      </div>
  </div>
</div>
@endsection
