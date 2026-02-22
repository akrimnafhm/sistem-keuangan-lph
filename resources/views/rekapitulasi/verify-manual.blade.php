<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Dokumen Manual - LPH</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <!-- Header -->
            <div class="text-center">
                <i class="fas fa-qrcode text-5xl text-blue-600 mb-4"></i>
                <h2 class="text-3xl font-extrabold text-gray-900">
                    Verifikasi Dokumen
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    Sistem Keuangan LPH - Verifikasi Manual
                </p>
            </div>

            <!-- Form -->
            <div class="bg-white shadow-md rounded-lg px-8 pt-6 pb-8">
                <form action="{{ route('rekapitulasi.verify-manual') }}" method="GET">
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="doc_id">
                            <i class="fas fa-hashtag text-gray-400"></i> ID Dokumen
                        </label>
                        <input 
                            type="text" 
                            id="doc_id" 
                            name="id" 
                            class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Masukkan ID Dokumen"
                            required>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="doc_hash">
                            <i class="fas fa-key text-gray-400"></i> Kode Hash (16 karakter)
                        </label>
                        <input 
                            type="text" 
                            id="doc_hash" 
                            name="hash" 
                            class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 font-mono leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Contoh: abc123def456"
                            maxlength="64"
                            required>
                        <p class="text-xs text-gray-500 mt-1">Masukkan minimal 16 karakter pertama dari hash</p>
                    </div>

                    <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-info-circle text-blue-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-blue-700">
                                    <strong>Format QR Offline:</strong><br>
                                    VERIFY|[ID]|[HASH]|[DATE]<br>
                                    <span class="text-xs">Contoh: VERIFY|5|abc123def456|2026-02-22</span>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <button 
                        type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded focus:outline-none focus:shadow-outline transition duration-150">
                        <i class="fas fa-check-circle mr-2"></i>
                        Verifikasi Dokumen
                    </button>

                    <div class="mt-4 text-center">
                        <a href="{{ route('rekapitulasi.index') }}" class="text-sm text-blue-600 hover:text-blue-800">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Kembali ke Dashboard
                        </a>
                    </div>
                </form>
            </div>

            <!-- Info -->
            <div class="text-center text-xs text-gray-500">
                <p>&copy; {{ date('Y') }} LPH UIN Sunan Kalijaga Yogyakarta</p>
            </div>
        </div>
    </div>
</body>
</html>
