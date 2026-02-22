<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Dokumen Rekapitulasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl w-full space-y-8">
            <!-- Header -->
            <div class="text-center">
                <i class="fas fa-shield-alt text-6xl {{ $isValid && $isIntegrityValid ? 'text-green-600' : 'text-red-600' }} mb-4"></i>
                <h2 class="text-3xl font-extrabold text-gray-900">
                    Verifikasi Dokumen Digital
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    Sistem Keuangan LPH - UIN Sunan Kalijaga
                </p>
            </div>

            <!-- Verification Result -->
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <!-- Status Banner -->
                @if($isValid && $isIntegrityValid)
                    <div class="bg-green-50 border-l-4 border-green-500 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-green-400 text-2xl"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-lg font-medium text-green-800">
                                    Dokumen Valid dan Terverifikasi
                                </h3>
                                <p class="mt-2 text-sm text-green-700">
                                    Dokumen ini telah diverifikasi dan tanda tangan digitalnya sah. Integritas dokumen terjaga.
                                </p>
                            </div>
                        </div>
                    </div>
                @elseif($isValid && !$isIntegrityValid)
                    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle text-yellow-400 text-2xl"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-lg font-medium text-yellow-800">
                                    Peringatan: Integritas Data Berubah
                                </h3>
                                <p class="mt-2 text-sm text-yellow-700">
                                    Link verifikasi valid, namun data dokumen telah berubah sejak ditandatangani.
                                </p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="bg-red-50 border-l-4 border-red-500 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-times-circle text-red-400 text-2xl"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-lg font-medium text-red-800">
                                    Dokumen Tidak Valid
                                </h3>
                                <p class="mt-2 text-sm text-red-700">
                                    Tanda tangan digital tidak cocok. Dokumen ini mungkin palsu atau telah dimodifikasi.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Document Information -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Dokumen</h3>
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2">
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Nomor Rekapitulasi</dt>
                            <dd class="mt-1 text-sm text-gray-900 font-semibold">{{ $rekap->no_rekap }}</dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Pelaku Usaha</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $rekap->pelakuUsaha->nama_usaha }}</dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Total Kontrak</dt>
                            <dd class="mt-1 text-sm text-gray-900 font-semibold">Rp {{ number_format($rekap->total_kontrak, 0, ',', '.') }}</dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $rekap->status === 'Final' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $rekap->status }}
                                </span>
                            </dd>
                        </div>
                        <div class="sm:col-span-2 border-t border-gray-200 pt-4">
                            <dt class="text-sm font-medium text-gray-500 mb-2">Tanda Tangan Digital</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <div class="bg-gray-50 p-3 rounded-md">
                                    <p><strong>Ditandatangani oleh:</strong> {{ $rekap->signatory->name ?? 'Kepala LPH' }} {{ $rekap->signatory->position ? '(' . $rekap->signatory->position . ')' : '' }}</p>
                                    @if($rekap->signature_date)
                                        <p class="mt-1"><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($rekap->signature_date)->locale('id')->translatedFormat('d F Y, H:i') }} WIB</p>
                                    @endif
                                    <p class="mt-2 text-xs font-mono bg-white p-2 rounded border break-all">
                                        <strong>Hash:</strong> {{ $rekap->signature_hash }}
                                    </p>
                                </div>
                            </dd>
                        </div>
                    </dl>
                </div>

                <!-- Actions -->
                <div class="px-6 py-4 bg-gray-50 text-center">
                    <p class="text-xs text-gray-500 mb-3">
                        Dokumen ini telah diverifikasi menggunakan sistem digital signature LPH UIN Sunan Kalijaga
                    </p>
                    @auth
                        <a href="{{ route('rekapitulasi.pdf', $rekap->id) }}" target="_blank" 
                           class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md transition">
                            <i class="fas fa-file-pdf mr-2"></i>
                            Lihat PDF Lengkap
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center text-xs text-gray-500">
                <p>&copy; {{ date('Y') }} LPH UIN Sunan Kalijaga Yogyakarta</p>
                <p class="mt-1">Sistem Digital Signature untuk Keamanan dan Autentikasi Dokumen</p>
            </div>
        </div>
    </div>
</body>
</html>
