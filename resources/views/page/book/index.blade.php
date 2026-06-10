<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Book') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    {{-- Header & Tombol Tambah --}}
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">Daftar Buku</h3>
                        <a href="{{ route('book.create') }}"
                            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                            <i class="fas fa-plus"></i> Add Book
                        </a>
                    </div>

                    {{-- Tabel --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm text-left border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                            <thead class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 uppercase text-xs">
                                <tr>
                                    <th class="px-3 py-3 text-center">No</th>
                                    <th class="px-3 py-3">ID Buku</th>
                                    <th class="px-3 py-3">Judul</th>
                                    <th class="px-3 py-3">Jenis Koleksi</th>
                                    <th class="px-3 py-3">Media</th>
                                    <th class="px-3 py-3">Pengarang</th>
                                    <th class="px-3 py-3">Penerbit</th>
                                    <th class="px-3 py-3 text-center">Tahun</th>
                                    <th class="px-3 py-3 text-center">Cetakan</th>
                                    <th class="px-3 py-3 text-center">Edisi</th>
                                    <th class="px-3 py-3 text-center">Status</th>
                                    <th class="px-3 py-3 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @php $no = 1; @endphp

                                @forelse($data as $i)
                                <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <td class="px-3 py-3 text-center text-gray-500">{{ $no++ }}</td>
                                    <td class="px-3 py-3 text-gray-700 dark:text-gray-200">{{ $i->id_buku }}</td>
                                    <td class="px-3 py-3 text-gray-700 dark:text-gray-200">{{ $i->judul }}</td>
                                    <td class="px-3 py-3 text-gray-700 dark:text-gray-200">{{ $i->jenis_koleksi }}</td>
                                    <td class="px-3 py-3 text-gray-700 dark:text-gray-200">{{ $i->media }}</td>
                                    <td class="px-3 py-3 text-gray-700 dark:text-gray-200">{{ $i->pengarang }}</td>
                                    <td class="px-3 py-3 text-gray-700 dark:text-gray-200">{{ $i->penerbit }}</td>
                                    <td class="px-3 py-3 text-center text-gray-700 dark:text-gray-200">{{ $i->tahun }}</td>
                                    <td class="px-3 py-3 text-center text-gray-700 dark:text-gray-200">{{ $i->cetakan }}</td>
                                    <td class="px-3 py-3 text-center text-gray-700 dark:text-gray-200">{{ $i->edisi }}</td>
                                    <td class="px-3 py-3 text-center">
                                        <span class="px-2 py-1 rounded-full text-xs font-medium
                                            {{ $i->status == 'Tersedia' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                            {{ $i->status }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3 text-center">
                                        <div class="flex items-center justify-center gap-2">

                                            {{-- Tombol Hapus --}}
                                            <form action="{{ route('book.destroy', $i->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus buku {{ $i->judul }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center gap-1 bg-red-100 hover:bg-red-500 text-red-600 hover:text-white text-xs font-medium px-3 py-1.5 rounded-full transition">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                @empty
                                <tr>
                                    <td colspan="13" class="px-6 py-10 text-center text-gray-400 dark:text-gray-500">
                                        <div class="flex flex-col items-center gap-2">
                                            <i class="fas fa-book-open text-3xl"></i>
                                            <span>Data buku belum tersedia.</span>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{-- End Tabel --}}

                </div>
            </div>
        </div>
    </div>
</x-app-layout>