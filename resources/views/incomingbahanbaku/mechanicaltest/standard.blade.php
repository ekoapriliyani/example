<x-app-layout>
    @php
        $backUrl = route('incomingbahanbaku.show', $incomingbahanbaku->id);
    @endphp

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Pengaturan Standard Requirement Mechanical Test') }}
            </h2>
            <a href="{{ $backUrl }}"
                class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition hover:bg-gray-50">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            <div class="overflow-hidden border border-gray-200 bg-white shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900">

                    @if (session('success'))
                        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="mb-6 rounded-lg border border-indigo-100 bg-indigo-50 p-4 text-sm text-gray-700">
                        Nomor Inspeksi:
                        <span class="font-semibold text-gray-900">{{ $incomingbahanbaku->nomor_inspeksi }}</span>
                    </div>

                    <p class="mb-6 text-sm text-gray-500">
                        Standard Requirement ini hanya berlaku untuk nomor inspeksi di atas. Nilai ini otomatis
                        muncul sebagai acuan pada form Tambah Mechanical Test dan header tabel/cetak.
                    </p>

                    <form
                        action="{{ route('incomingbahanbaku.mechanical_test.standard.update', $incomingbahanbaku->id) }}"
                        method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <x-input-label for="standard_tensile" :value="__('Standard Requirement - Hasil Tensile')" />
                                <x-text-input id="standard_tensile" name="standard_tensile" type="text"
                                    class="mt-1 block w-full" :value="old('standard_tensile', $incomingbahanbaku->standard_tensile)"
                                    placeholder="Contoh: Min. 350 MPa" />
                                <x-input-error class="mt-2" :messages="$errors->get('standard_tensile')" />
                            </div>

                            <div>
                                <x-input-label for="standard_coatingweight"
                                    :value="__('Standard Requirement - Hasil Coating Weight')" />
                                <x-text-input id="standard_coatingweight" name="standard_coatingweight" type="text"
                                    class="mt-1 block w-full" :value="old('standard_coatingweight', $incomingbahanbaku->standard_coatingweight)"
                                    placeholder="Contoh: Min. 60 g/m²" />
                                <x-input-error class="mt-2" :messages="$errors->get('standard_coatingweight')" />
                            </div>

                            <div class="md:col-span-2">
                                <x-input-label for="standard_puntir" :value="__('Standard Requirement - Hasil Puntir')" />
                                <x-text-input id="standard_puntir" name="standard_puntir" type="text"
                                    class="mt-1 block w-full" :value="old('standard_puntir', $incomingbahanbaku->standard_puntir)"
                                    placeholder="Contoh: Min. 10 kali" />
                                <x-input-error class="mt-2" :messages="$errors->get('standard_puntir')" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-4 border-t border-gray-100 pt-4">
                            <a href="{{ $backUrl }}"
                                class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition duration-150 ease-in-out hover:bg-gray-50">
                                {{ __('Batal') }}
                            </a>

                            <x-primary-button class="bg-indigo-600 hover:bg-indigo-700">
                                {{ __('Simpan Pengaturan') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
