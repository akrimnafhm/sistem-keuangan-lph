<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-700 leading-tight">
            {{ __('Edit Penandatangan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 border rounded-lg dark:border-gray-300 bg-gray-50 shadow-lg">
                <div class="text-gray-900 dark:text-gray-100">

                    <form method="POST" action="{{ route('signatory.update', $signatory->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-700 mb-2">Nama Penandatangan</label>
                            <input type="text" name="name"
                                class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm dark:border-gray-300 bg-white text-gray-700 dark:text-gray-700 focus:ring-indigo-500 focus:border-indigo-500 @error('name') border-red-500 @else border-gray-300 @enderror"
                                value="{{ old('name', $signatory->name) }}" required>
                            @error('name')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-700 mb-2">Posisi / Jabatan</label>
                            <input type="text" name="position"
                                class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm dark:border-gray-300 bg-white text-gray-700 dark:text-gray-700 focus:ring-indigo-500 focus:border-indigo-500 @error('position') border-red-500 @else border-gray-300 @enderror"
                                value="{{ old('position', $signatory->position) }}" required>
                            @error('position')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-700 mb-2">Status</label>
                            <select name="is_active" class="mt-1 block w-full px-3 py-2 border rounded-md shadow-sm dark:border-gray-300 bg-white text-gray-700 dark:text-gray-700 border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="1" @selected($signatory->is_active == 1)>Aktif</option>
                                <option value="0" @selected($signatory->is_active == 0)>Nonaktif</option>
                            </select>
                        </div>

                        <div class="flex items-center justify-end space-x-2 mt-4 pt-4 border-t border-gray-300">
                            <a href="{{ route('signatory.index') }}"
                                class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600 focus:outline-none transition ease-in-out duration-150">
                                Batal
                            </a>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-700 focus:outline-none transition ease-in-out duration-150">
                                Simpan
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
