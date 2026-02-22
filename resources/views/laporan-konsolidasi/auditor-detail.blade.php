<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-700 leading-tight">
                {{ __('Detail Laporan Auditor') }} {{ $auditor->nama }}
            </h2>
        </div>
    </x-slot>

    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <div class="flex justify-between items-center flex-wrap gap-3">
            <div>
                <p class="text-sm text-gray-600">Periode Laporan:</p>
                <p class="text-lg font-bold text-gray-800">{{ $periodText }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-600">Total Diterima Auditor:</p>
                <p class="text-2xl font-bold text-indigo-600">Rp
                    {{ number_format($summary['total_diterima'], 0, ',', '.') }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ $summary['jumlah_audit'] }} audit</p>
            </div>
        </div>
    </div>

    <div class="mb-4 flex justify-end gap-2">
        <a href="{{ route('laporan-konsolidasi.index', ['start_date' => $startDateValue, 'end_date' => $endDateValue]) }}"
            class="px-4 py-2 bg-gray-600 text-white text-sm font-semibold rounded-md hover:bg-gray-700 transition">
            Kembali
        </a>
        <a href="{{ route('laporan-konsolidasi.pdf-auditor', ['auditor' => $auditor->id, 'start_date' => $startDateValue, 'end_date' => $endDateValue]) }}"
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

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelaku
                        Usaha</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Honorarium</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">UHPD
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Transport</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Hotel
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Pesawat
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($detailAuditor as $index => $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            <div>
                                <p class="font-semibold">{{ $item->rekapitulasiBiaya?->pelakuUsaha?->nama_usaha ?? '-' }}
                                </p>
                                <p class="text-xs text-gray-500">{{ $item->rekapitulasiBiaya?->no_rekap ?? '-' }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">Rp
                            {{ number_format($item->honorarium, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">Rp
                            {{ number_format($item->uhpd_dibagi, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">Rp
                            {{ number_format($item->biaya_transport, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">Rp
                            {{ number_format($item->hotel_dibagi, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right text-gray-900">Rp
                            {{ number_format($item->biaya_pesawat, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-bold text-indigo-600">Rp
                            {{ number_format($item->total_diterima, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-10 text-center text-sm text-gray-500">Tidak ada data audit untuk
                            auditor ini pada periode tersebut</td>
                    </tr>
                @endforelse
            </tbody>
            @if($detailAuditor->count() > 0)
                <tfoot class="bg-gray-100 font-bold">
                    <tr>
                        <td colspan="2" class="px-6 py-4 text-right text-sm text-gray-700">TOTAL</td>
                        <td class="px-6 py-4 text-right text-sm text-gray-700">Rp
                            {{ number_format($summary['total_honorarium'], 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right text-sm text-gray-700">Rp
                            {{ number_format($summary['total_uhpd'], 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right text-sm text-gray-700">Rp
                            {{ number_format($summary['total_transport'], 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right text-sm text-gray-700">Rp
                            {{ number_format($summary['total_hotel'], 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right text-sm text-gray-700">Rp
                            {{ number_format($summary['total_pesawat'], 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-right text-sm text-indigo-700">Rp
                            {{ number_format($summary['total_diterima'], 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</x-app-layout>