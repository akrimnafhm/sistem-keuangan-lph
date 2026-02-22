<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-700 leading-tight">
                {{ __('Detail Laporan') }} {{ $namaInstitusiLabel }}
            </h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- INFO PERIODE --}}
            <div class="bg-white rounded-lg shadow p-4 mb-6">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-gray-600">Periode Laporan:</p>
                        <p class="text-xl font-bold text-gray-800">{{ $periodText }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-600">Total {{ $namaInstitusiLabel }}:</p>
                        <p class="text-3xl font-bold text-indigo-600">Rp {{ number_format($total, 0, ',', '.') }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $jumlah }} pelaku usaha</p>
                    </div>
                </div>
            </div>

            {{-- TOMBOL DOWNLOAD PDF --}}
            <div class="mb-4 flex justify-end gap-2">
                <a href="{{ route('laporan-konsolidasi.index', ['start_date' => $startDateValue, 'end_date' => $endDateValue]) }}"
                    class="px-4 py-2 bg-gray-600 text-white text-sm font-semibold rounded-md hover:bg-gray-700 transition">
                    Kembali
                </a>
                <a href="{{ route('laporan-konsolidasi.pdf', ['start_date' => $startDateValue, 'end_date' => $endDateValue, 'institusi' => $institusi]) }}"
                    target="_blank"
                    class="px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-md hover:bg-green-700 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    Download PDF
                </a>
            </div>

            {{-- TABEL DETAIL --}}
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                No
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $institusi === 'all' ? 'No STTD' : 'No Rekap' }}
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Pelaku Usaha
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Wilayah
                            </th>
                            @if($institusi !== 'all')
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Total Kontrak
                                </th>
                            @endif
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $namaInstitusiLabel }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @if($institusi === 'all')
                            @forelse($pelakuUsahaDetail as $index => $usaha)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600">
                                        {{ $usaha->no_sttd }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        <p class="font-semibold">{{ $usaha->nama_usaha }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $usaha->city?->name }}, {{ $usaha->city?->province?->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-indigo-600">
                                        Rp {{ number_format($usaha->biaya, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500">
                                        Tidak ada data untuk periode ini
                                    </td>
                                </tr>
                            @endforelse
                        @else
                            @forelse($rekapitulasi as $index => $rekap)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600">
                                        {{ $rekap->no_rekap }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-900">
                                        <div>
                                            <p class="font-semibold">{{ $rekap->pelakuUsaha->nama_usaha }}</p>
                                            <p class="text-xs text-gray-500">{{ $rekap->pelakuUsaha->no_sttd }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $rekap->pelakuUsaha->city?->name }},
                                        {{ $rekap->pelakuUsaha->city?->province?->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold">
                                        Rp {{ number_format($rekap->total_kontrak, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-indigo-600">
                                        Rp {{ number_format($rekap->$kolom, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">
                                        Tidak ada data untuk periode ini
                                    </td>
                                </tr>
                            @endforelse
                        @endif
                    </tbody>
                    @if(($institusi === 'all' && $pelakuUsahaDetail->count() > 0) || ($institusi !== 'all' && $rekapitulasi->count() > 0))
                        <tfoot class="bg-gray-100 font-bold">
                            <tr>
                                <td colspan="{{ $institusi === 'all' ? 4 : 5 }}"
                                    class="px-6 py-4 text-right text-sm text-gray-700">
                                    TOTAL:
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-700">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>

        </div>
    </div>
</x-app-layout>