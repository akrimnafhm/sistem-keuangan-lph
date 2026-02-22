<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-700 leading-tight">
            {{ __('Rekapitulasi Biaya Audit') }}
        </h2>
    </x-slot>

    <div class="p-6 border rounded-lg dark:border-gray-300 bg-gray-50 shadow-lg">

        <form id="rekapitulasi-form" method="POST" action="{{ route('rekapitulasi.store') }}">
            @csrf

            <input type="hidden" name="pelaku_usaha_id" value="{{ $pelakuUsaha->id }}">
            <input type="hidden" name="total_kontrak" value="{{ $pelakuUsaha->nilai_kontrak }}">
            <input type="hidden" name="signatory_id" id="signatory_id" value="">

            {{-- LOGIC WARNA BADGE SKALA USAHA --}}
            @php
                $badgeClass = match ($pelakuUsaha->skala_usaha) {
                    'Mikro' => 'bg-yellow-100 text-yellow-800 border border-yellow-200',
                    'Kecil' => 'bg-green-100 text-green-800 border border-green-200',
                    'Menengah' => 'bg-blue-100 text-blue-800 border border-blue-200',
                    'Besar' => 'bg-purple-100 text-purple-800 border border-purple-200',
                    default => 'bg-gray-100 text-gray-800 border border-gray-200',
                };
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- KOLOM 1: PELAKU USAHA --}}
                <div class="space-y-4 border-b lg:border-b-0 lg:border-r border-gray-300 pb-4 lg:pb-0 lg:pr-6">
                    <h3 class="text-md font-bold text-gray-600 border-b border-gray-300 pb-2 mb-3">
                        Pelaku Usaha
                    </h3>

                    <div class="bg-white p-4 rounded-xl border border-gray-200 space-y-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase">Nama Usaha</label>
                            <p class="text-sm font-semibold text-gray-700">{{ $pelakuUsaha->nama_usaha }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase">No. STTD</label>
                            <p class="text-sm font-semibold text-gray-700">{{ $pelakuUsaha->no_sttd }}</p>
                        </div>

                        {{-- SKALA USAHA (Badge Style) --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Skala Usaha</label>
                            <span class="inline-block px-3 py-1 text-xs font-bold rounded-full {{ $badgeClass }}">
                                {{ ucfirst($pelakuUsaha->skala_usaha) }}
                            </span>
                        </div>

                        {{-- LOKASI (Terpisah) --}}
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase">Lokasi</label>
                            <p class="text-sm text-gray-600">
                                {{ $pelakuUsaha->city->name ?? '-' }}, {{ $pelakuUsaha->city->province->name ?? '-' }}
                            </p>
                        </div>

                        <div class="pt-2 border-t border-gray-200 mt-2">
                            <label class="block text-xs font-bold text-gray-400 uppercase">Total Biaya</label>
                            <p class="text-lg font-bold text-indigo-600">
                                Rp {{ number_format($pelakuUsaha->biaya, 2, ',', '.') }}
                            </p>
                        </div>
                    </div>

                </div>

                {{-- KOLOM 2: BIAYA DB (Read Only) --}}
                <div class="space-y-4 border-b lg:border-b-0 lg:border-r border-gray-300 pb-4 lg:pb-0 lg:pr-6">
                    <h3 class="text-md font-bold text-gray-600 border-b border-gray-300 pb-2 mb-3">
                        Rincian Biaya Tetap
                    </h3>

                    <div class="space-y-3 text-sm text-gray-600">

                        <div class="flex justify-between">
                            <span>BPJPH</span>
                            <span class="font-semibold">Rp {{ number_format($tarif_bpjph ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>LPH</span>
                            <span class="font-semibold">Rp {{ number_format($tarif_lph ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>UIN</span>
                            <span class="font-semibold">Rp {{ number_format($tarif_uin ?? 0, 0, ',', '.') }}</span>
                        </div>

                        {{-- UNIT COST AUDITOR (Teks Biasa) --}}
                        <div class="flex justify-between">
                            <span>Unit Cost Auditor</span>
                            <span class="font-bold text-gray-800">{{ number_format($unit_cost, 0) }}%</span>
                        </div>

                        <div class="pt-3 border-t border-gray-300 space-y-3">
                            <div class="bg-amber-50 border-l-4 border-amber-500 p-3 mb-4 rounded">
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-amber-800">
                                            Perhatian: Wilayah audit tidak dapat diubah setelah data disimpan. Pastikan Anda memilih wilayah dengan benar.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-600 mb-1">Wilayah Audit</label>
                                <select name="wilayah" required
                                    class="block w-full px-3 py-2 border rounded-md shadow-sm border-gray-300 bg-white text-gray-700 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="">-- Pilih Wilayah --</option>
                                    <option value="dalam_kota">Dalam Kota</option>
                                    <option value="luar_kota">Luar Kota</option>
                                </select>
                            </div>

                            <div class="pt-2">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="font-bold text-gray-700">UHPD Auditor</span>
                                    <span id="uhpd_text" class="font-bold text-indigo-600">
                                        Rp {{ number_format($province->uhpd_dalam_kota ?? 0, 0, ',', '.') }}
                                    </span>
                                </div>
                                <input type="hidden" name="tarif_uhpd" id="uhpd_input"
                                    value="{{ $province->uhpd_dalam_kota ?? 0 }}">
                            </div>

                            <div>
                                <div class="flex justify-between items-center mb-1">
                                    <span class="font-bold text-gray-700">Transport</span>
                                    <span id="transport_text" class="font-bold text-indigo-600">
                                        Rp {{ number_format($province->transport_dalam_kota ?? 0, 0, ',', '.') }}
                                    </span>
                                </div>
                                <input type="hidden" name="biaya_transport" id="transport_input"
                                    value="{{ $province->transport_dalam_kota ?? 0 }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KOLOM 3: INPUT OPSIONAL --}}
                <div class="space-y-4">
                    <h3 class="text-md font-bold text-gray-600 border-b border-gray-300 pb-2 mb-3">
                        Biaya Lainnya
                    </h3>

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Unit Cost (Rp)</label>
                        <input type="number" name="unit_cost_nominal"
                            class="block w-full px-3 py-2 border rounded-md shadow-sm border-gray-300 bg-white text-gray-700 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    </div>

                    <div class="bg-white p-3 rounded-lg border border-gray-200">
                        <div class="flex items-center justify-between mb-2">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" id="hotel_check"
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm font-bold text-gray-700">Biaya Hotel</span>
                            </label>
                            <span class="text-xs text-gray-400">Max:
                                {{ number_format($province->hotel_luar_kota ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <input type="number" name="biaya_hotel" id="hotel_input"
                            max="{{ $province->hotel_luar_kota ?? 0 }}" disabled
                            class="block w-full px-3 py-2 border rounded-md shadow-sm border-gray-300 bg-white text-gray-700 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm disabled:bg-gray-100 disabled:text-gray-400"
                            placeholder="0">
                    </div>

                    <div class="bg-white p-3 rounded-lg border border-gray-200">
                        <div class="flex items-center justify-between mb-2">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" id="pesawat_check"
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm font-bold text-gray-700">Tiket Pesawat</span>
                            </label>
                            <span class="text-xs text-gray-400">Max:
                                {{ number_format($province->tiket_pesawat_luar_kota ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <input type="number" name="biaya_pesawat" id="pesawat_input"
                            max="{{ $province->tiket_pesawat_luar_kota ?? 0 }}" disabled
                            class="block w-full px-3 py-2 border rounded-md shadow-sm border-gray-300 bg-white text-gray-700 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm disabled:bg-gray-100 disabled:text-gray-400"
                            placeholder="0">
                    </div>
                </div>

            </div>

            {{-- TOMBOL AKSI --}}
            <div class="flex items-center justify-end space-x-3 mt-8 pt-4 border-t border-gray-300">
                {{-- Tombol Batal --}}
                <a href="{{ route('rekapitulasi.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition ease-in-out duration-150">
                    {{ __('Batal') }}
                </a>

                <button type="submit" name="submit_action" value="draft"
                    class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition ease-in-out duration-150">
                    {{ __('Simpan Draft') }}
                </button>

                <button type="submit" name="submit_action" value="final"
                    class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 focus:bg-green-700 active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition ease-in-out duration-150">
                    {{ __('Simpan Final') }}
                </button>
            </div>

        </form>
    </div>

    <script>
        // GLOBAL FUNCTIONS FOR SIGNATORY MODAL
        function loadSignatoriesForDropdown() {
            console.log('Loading signatories from API');
            fetch('{{ route("signatory.active") }}')
                .then(response => {
                    console.log('API Response status:', response.status);
                    return response.json();
                })
                .then(signatories => {
                    console.log('Signatories loaded:', signatories);
                    const select = document.getElementById('signatory-select');
                    select.innerHTML = '<option value="">-- Pilih Penandatangan --</option>';
                    
                    signatories.forEach(sig => {
                        const option = document.createElement('option');
                        option.value = sig.id;
                        option.textContent = `${sig.name} - ${sig.position}`;
                        select.appendChild(option);
                    });
                })
                .catch(error => console.error('Error loading signatories:', error));
        }

        function submitWithSignatory() {
            console.log('=== submitWithSignatory called ===');
            const signatoryId = document.getElementById('signatory-select').value;
            console.log('Selected signatory ID:', signatoryId);
            
            if (!signatoryId) {
                alert('Silakan pilih penandatangan terlebih dahulu');
                return;
            }
            
            const form = document.getElementById('rekapitulasi-form');
            console.log('Setting signatory_id field...');
            const signatory_id_field = document.getElementById('signatory_id');
            signatory_id_field.value = signatoryId;
            console.log('signatory_id field value after set:', signatory_id_field.value);
            
            // Set submit_action to final (since we're not clicking button)
            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'submit_action';
            actionInput.value = 'final';
            form.appendChild(actionInput);
            console.log('Added hidden submit_action field');
            
            document.getElementById('signatory-modal-dropdown').classList.add('hidden');
            console.log('Modal hidden, about to submit form');
            console.log('Form action:', form.action);
            console.log('Form method:', form.method);
            
            form.submit();
            console.log('form.submit() called');
        }

        function closeSignatoryModalDropdown() {
            document.getElementById('signatory-modal-dropdown').classList.add('hidden');
        }

        document.addEventListener('DOMContentLoaded', function() {
            const wilayahSelect = document.querySelector('select[name="wilayah"]');
            const uhpdText = document.getElementById('uhpd_text');
            const transportText = document.getElementById('transport_text');
            const uhpdInput = document.getElementById('uhpd_input');
            const transportInput = document.getElementById('transport_input');
            const hotelInput = document.getElementById('hotel_input');
            const pesawatInput = document.getElementById('pesawat_input');
            const form = document.getElementById('rekapitulasi-form');

            const biaya = {
                dalam: {
                uhpd: {{ $province->uhpd_dalam_kota ?? 0 }},
                transport: {{ $province->transport_dalam_kota ?? 0 }},
            },
            luar: {
                uhpd: {{ $province->uhpd_luar_kota ?? 0 }},
                transport: {{ $province->transport_luar_kota ?? 0 }},
                hotel: {{ $province->hotel_luar_kota ?? 0 }},
                pesawat: {{ $province->tiket_pesawat_luar_kota ?? 0 }},
            }
        };

        wilayahSelect.addEventListener('change', function () {
            const tipe = this.value === 'luar_kota' ? 'luar' : 'dalam';

            uhpdText.innerText = 'Rp ' + biaya[tipe].uhpd.toLocaleString('id-ID');
            transportText.innerText = 'Rp ' + biaya[tipe].transport.toLocaleString('id-ID');

            uhpdInput.value = biaya[tipe].uhpd;
            transportInput.value = biaya[tipe].transport;

            if (tipe === 'luar') {
                hotelInput.max = biaya.luar.hotel;
                pesawatInput.max = biaya.luar.pesawat;

                hotelInput.disabled = !document.getElementById('hotel_check').checked;
                pesawatInput.disabled = !document.getElementById('pesawat_check').checked;
            } else {
                hotelInput.value = '';
                pesawatInput.value = '';
                hotelInput.disabled = true;
                pesawatInput.disabled = true;
                document.getElementById('hotel_check').checked = false;
                document.getElementById('pesawat_check').checked = false;
            }
        });

        document.getElementById('hotel_check').onchange = e => {
            if (wilayahSelect.value === 'luar_kota') {
                hotelInput.disabled = !e.target.checked;
            } else {
                e.target.checked = false;
                alert('Biaya hotel hanya tersedia untuk Audit Luar Kota');
            }
        };

        document.getElementById('pesawat_check').onchange = e => {
            if (wilayahSelect.value === 'luar_kota') {
                pesawatInput.disabled = !e.target.checked;
            } else {
                e.target.checked = false;
                alert('Biaya pesawat hanya tersedia untuk Audit Luar Kota');
            }
        };

        console.log('=== FORM INTERCEPTION SCRIPT LOADED ===');

        // FORM SUBMIT INTERCEPTION FOR FINAL STATUS
        console.log('Form element found:', form);
        
        if (!form) {
            console.error('FORM NOT FOUND - Script halted');
            throw new Error('Form element not found');
        }
        
        let lastClickedButton = null;

        // Capture which button was clicked
        const submitButtons = form.querySelectorAll('button[type="submit"]');
        console.log('Submit buttons found:', submitButtons.length, submitButtons);
        
        submitButtons.forEach((button, index) => {
            console.log(`Attaching click handler to button ${index}:`, button.name, button.value);
            button.addEventListener('click', function(e) {
                console.log('Button clicked:', this.name, this.value);
                lastClickedButton = this;
            });
        });

        form.addEventListener('submit', function(e) {
            console.log('=== FORM SUBMIT EVENT TRIGGERED ===');
            console.log('lastClickedButton:', lastClickedButton);
            const isFinal = lastClickedButton && lastClickedButton.name === 'submit_action' && lastClickedButton.value === 'final';
            console.log('isFinal:', isFinal);
            
            if (isFinal) {
                e.preventDefault();
                console.log('preventDefault called - Modal should show');
                loadSignatoriesForDropdown();
                const select = document.getElementById('signatory-select');
                const currentSignatoryId = document.getElementById('signatory_id').value;
                if (currentSignatoryId) {
                    select.value = currentSignatoryId;
                }
                const modal = document.getElementById('signatory-modal-dropdown');
                if (modal) {
                    modal.classList.remove('hidden');
                    console.log('Modal shown');
                } else {
                    console.error('Modal not found');
                }
            }
        });

        // Close modal on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeSignatoryModalDropdown();
            }
        });
        }); // End DOMContentLoaded
    </script>

    <!-- SIGNATORY SELECTION MODAL WITH DROPDOWN -->
    <div id="signatory-modal-dropdown" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
            <div class="bg-indigo-600 text-white px-6 py-4 flex items-center justify-between">
                <h3 class="text-lg font-bold">Pilih Penandatangan</h3>
                <button type="button" onclick="closeSignatoryModalDropdown()"
                    class="text-white hover:bg-indigo-700 p-1 rounded">
                    ✕
                </button>
            </div>

            <div class="p-6">
                <label class="block text-sm font-medium text-gray-700 mb-3">Penandatangan Dokumen</label>
                <select id="signatory-select" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">-- Pilih Penandatangan --</option>
                </select>
            </div>

            <div class="bg-gray-100 px-6 py-3 border-t border-gray-200 flex justify-end space-x-2">
                <button type="button" onclick="closeSignatoryModalDropdown()"
                    class="px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500 transition">
                    Batal
                </button>
                <button type="button" onclick="submitWithSignatory()"
                    class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition font-bold">
                    Lanjutkan
                </button>
            </div>
        </div>
    </div>
</x-app-layout>