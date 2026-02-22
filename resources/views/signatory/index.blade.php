<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-700 leading-tight">
            {{ __('Master Data Penandatangan') }}
        </h2>
    </x-slot>

    {{-- Pesan Sukses --}}
    @if(session('success'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    {{-- TOMBOL TAMBAH --}}
    <div class="mb-4">
        <a href="{{ route('signatory.create') }}"
            class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow-sm text-sm transition">
            + Tambah Penandatangan
        </a>
    </div>

    {{-- Container Tabel --}}
    <div class="bg-white dark:bg-gray-100 overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-200 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">Posisi/Jabatan</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($signatories as $index => $signatory)
                        <tr class="bg-white hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ ($signatories->currentPage() - 1) * 15 + $index + 1 }}
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $signatory->name }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $signatory->position }}
                            </td>
                            <td class="px-6 py-4">
                                @if($signatory->is_active)
                                    <span class="px-2 py-1 text-xs font-semibold leading-tight rounded-full text-green-700 bg-green-100">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold leading-tight rounded-full text-red-700 bg-red-100">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center space-x-3">
                                    <a href="{{ route('signatory.edit', $signatory->id) }}"
                                        class="inline-block text-blue-700 hover:text-blue-900 font-medium text-xs border border-blue-400 hover:bg-blue-50 px-3 py-1 rounded transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('signatory.destroy', $signatory->id) }}" method="POST" 
                                        onsubmit="return confirm('Yakin ingin menghapus?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-block text-red-700 hover:text-red-900 font-medium text-xs border border-red-400 hover:bg-red-50 px-3 py-1 rounded transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500 italic">
                                Data penandatangan tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $signatories->links() }}
    </div>
</x-app-layout>