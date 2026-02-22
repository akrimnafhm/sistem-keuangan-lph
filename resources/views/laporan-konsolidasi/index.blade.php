<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-700 leading-tight">
            {{ __('Laporan Keuangan') }}
        </h2>
    </x-slot>

    {{-- FILTER PERIODE --}}
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" action="{{ route('laporan-konsolidasi.index') }}" class="flex items-center gap-4 flex-wrap">
            <label class="text-base font-semibold text-gray-700 flex items-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M6 2a1 1 0 011 1v1h6V3a1 1 0 112 0v1h1a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2h1V3a1 1 0 011-1zm10 7H4v7a1 1 0 001 1h10a1 1 0 001-1V9zM5 7h10V6H5v1z" />
                </svg>
                Filter Periode:
            </label>

            {{-- Tanggal Mulai --}}
            <input type="date" name="start_date" id="start_date" value="{{ $startDateValue }}"
                class="px-4 py-1.5 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent font-medium text-sm text-gray-700">

            <span class="text-sm font-medium text-gray-600">s/d</span>

            {{-- Tanggal Akhir --}}
            <input type="date" name="end_date" id="end_date" value="{{ $endDateValue }}"
                class="px-4 py-1.5 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent font-medium text-sm text-gray-700">

            {{-- Submit Button --}}
            <button type="submit"
                class="px-4 py-1.5 bg-indigo-600 text-white font-semibold text-sm rounded-md hover:bg-indigo-700 transition">
                Tampilkan
            </button>

            {{-- Data Badge --}}
            <div class="ml-auto">
                <span
                    class="px-3 py-1 bg-indigo-100 text-indigo-700 font-semibold rounded-full text-xs whitespace-nowrap border border-indigo-300">
                    Data: {{ $periodText }}
                </span>
            </div>
        </form>
    </div>

    {{-- RINGKASAN KEUANGAN --}}
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-700">Ringkasan Keuangan</h3>
            <div class="flex gap-2">
                <a href="{{ route('laporan-konsolidasi.pdf-konsolidasi', ['start_date' => $startDateValue, 'end_date' => $endDateValue]) }}"
                    target="_blank"
                    class="px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-md hover:bg-green-700 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    PDF Laporan Lengkap
                </a>
                <a href="{{ route('laporan-konsolidasi.pdf-tahunan', ['year' => $year, 'institusi' => $institusi]) }}"
                    target="_blank"
                    class="px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-md hover:bg-green-700 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    PDF Laporan Tahunan
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- TOTAL KONTRAK --}}
            <div
                class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition bg-white">
                <div class="flex justify-between items-start mb-3">
                    <h5 class="text-lg font-bold text-gray-800">Total Kontrak</h5>
                    <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs font-semibold rounded">
                        {{ $jumlah_pelaku_usaha }} usaha
                    </span>
                </div>
                <p class="text-2xl font-bold text-gray-900 mb-3">
                    Rp {{ number_format($totals['total_kontrak'], 0, ',', '.') }}
                </p>
                <div class="flex gap-2">
                    <a href="{{ route('laporan-konsolidasi.detail', ['start_date' => $startDateValue, 'end_date' => $endDateValue, 'institusi' => 'all']) }}"
                        class="flex-1 px-3 py-1.5 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700 transition text-center">
                        Detail
                    </a>
                    <a href="{{ route('laporan-konsolidasi.pdf', ['start_date' => $startDateValue, 'end_date' => $endDateValue, 'institusi' => 'all']) }}"
                        target="_blank"
                        class="px-3 py-1.5 bg-white border border-indigo-600 text-indigo-600 text-sm font-semibold rounded-md hover:bg-indigo-50 transition">
                        PDF
                    </a>
                </div>
            </div>

            {{-- BPJPH --}}
            <div
                class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition bg-white">
                <div class="flex justify-between items-start mb-3">
                    <h5 class="text-lg font-bold text-gray-800">BPJPH</h5>
                    <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs font-semibold rounded">
                        {{ $rekapitulasi->where('potongan_bpjph', '>', 0)->count() }} usaha
                    </span>
                </div>
                <p class="text-2xl font-bold text-gray-900 mb-3">
                    Rp {{ number_format($totals['bpjph'], 0, ',', '.') }}
                </p>
                <div class="flex gap-2">
                    <a href="{{ route('laporan-konsolidasi.detail', ['start_date' => $startDateValue, 'end_date' => $endDateValue, 'institusi' => 'bpjph']) }}"
                        class="flex-1 px-3 py-1.5 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700 transition text-center">
                        Detail
                    </a>
                    <a href="{{ route('laporan-konsolidasi.pdf', ['start_date' => $startDateValue, 'end_date' => $endDateValue, 'institusi' => 'bpjph']) }}"
                        target="_blank"
                        class="px-3 py-1.5 bg-white border border-indigo-600 text-indigo-600 text-sm font-semibold rounded-md hover:bg-indigo-50 transition">
                        PDF
                    </a>
                </div>
            </div>

            {{-- UIN --}}
            <div
                class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition bg-white">
                <div class="flex justify-between items-start mb-3">
                    <h5 class="text-lg font-bold text-gray-800">UIN</h5>
                    <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs font-semibold rounded">
                        {{ $rekapitulasi->where('potongan_uin', '>', 0)->count() }} usaha
                    </span>
                </div>
                <p class="text-2xl font-bold text-gray-900 mb-3">
                    Rp {{ number_format($totals['uin'], 0, ',', '.') }}
                </p>
                <div class="flex gap-2">
                    <a href="{{ route('laporan-konsolidasi.detail', ['start_date' => $startDateValue, 'end_date' => $endDateValue, 'institusi' => 'uin']) }}"
                        class="flex-1 px-3 py-1.5 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700 transition text-center">
                        Detail
                    </a>
                    <a href="{{ route('laporan-konsolidasi.pdf', ['start_date' => $startDateValue, 'end_date' => $endDateValue, 'institusi' => 'uin']) }}"
                        target="_blank"
                        class="px-3 py-1.5 bg-white border border-indigo-600 text-indigo-600 text-sm font-semibold rounded-md hover:bg-indigo-50 transition">
                        PDF
                    </a>
                </div>
            </div>

            {{-- LPH --}}
            <div
                class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition bg-white">
                <div class="flex justify-between items-start mb-3">
                    <h5 class="text-lg font-bold text-gray-800">LPH</h5>
                    <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs font-semibold rounded">
                        {{ $rekapitulasi->where('biaya_admin_lph', '>', 0)->count() }} usaha
                    </span>
                </div>
                <p class="text-2xl font-bold text-gray-900 mb-3">
                    Rp {{ number_format($totals['lph_admin'], 0, ',', '.') }}
                </p>
                <div class="flex gap-2">
                    <a href="{{ route('laporan-konsolidasi.detail', ['start_date' => $startDateValue, 'end_date' => $endDateValue, 'institusi' => 'lph_admin']) }}"
                        class="flex-1 px-3 py-1.5 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700 transition text-center">
                        Detail
                    </a>
                    <a href="{{ route('laporan-konsolidasi.pdf', ['start_date' => $startDateValue, 'end_date' => $endDateValue, 'institusi' => 'lph_admin']) }}"
                        target="_blank"
                        class="px-3 py-1.5 bg-white border border-indigo-600 text-indigo-600 text-sm font-semibold rounded-md hover:bg-indigo-50 transition">
                        PDF
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- LAPORAN AUDITOR --}}
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-700">Laporan Auditor</h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow p-4 border border-gray-200">
                <p class="text-sm text-gray-500">Jumlah Auditor yang Bertugas</p>
                <p class="text-2xl font-bold text-gray-900">{{ $auditorSummary['jumlah_auditor'] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-4 border border-gray-200">
                <p class="text-sm text-gray-500">Total Honorarium</p>
                <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($auditorSummary['total_honorarium'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-4 border border-gray-200">
                <p class="text-sm text-gray-500">Total Biaya Operasional</p>
                <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($auditorSummary['total_biaya_ops'], 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Auditor</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Penugasan</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total Diterima</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($laporanAuditor as $index => $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $item->auditor?->nama ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">{{ number_format($item->jumlah_audit, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-bold text-indigo-600">Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('laporan-konsolidasi.auditor-detail', ['auditor_id' => $item->auditor_id, 'start_date' => $startDateValue, 'end_date' => $endDateValue]) }}"
                                        class="px-3 py-1.5 bg-indigo-600 text-white text-xs font-semibold rounded-md hover:bg-indigo-700 transition">
                                        Detail
                                    </a>
                                    <a href="{{ route('laporan-konsolidasi.pdf-auditor', ['auditor' => $item->auditor_id, 'start_date' => $startDateValue, 'end_date' => $endDateValue]) }}"
                                        target="_blank"
                                        class="px-3 py-1.5 bg-green-600 text-white text-xs font-semibold rounded-md hover:bg-green-700 transition">
                                        PDF
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500">Tidak ada data auditor pada periode ini</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    </div>
    </div>
</x-app-layout>