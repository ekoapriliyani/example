<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Detail Inspeksi Incoming') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('incomingbahanbaku.index') }}"
                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition duration-150 ease-in-out hover:bg-gray-50">
                    Kembali
                </a>
                <button type="button" onclick="printInspeksi()"
                    class="inline-flex items-center gap-2 rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition duration-150 ease-in-out hover:bg-gray-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak
                </button>

                @php
                    $isApproved = $incomingbahanbaku->approval_status === 'APPROVED';
                @endphp

                {{-- Tambah Inspeksi --}}
                @if ($isApproved)
                    <button type="button" disabled
                        class="inline-flex cursor-not-allowed items-center gap-2 rounded-md bg-gray-400 px-4 py-2 text-sm font-semibold text-white opacity-60 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Tambah Inspeksi
                    </button>
                @else
                    <a href="{{ route('incomingbahanbaku.inspeksi', $incomingbahanbaku->id) }}"
                        class="inline-flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Tambah Inspeksi
                    </a>
                @endif

                {{-- Mechanical Test --}}
                @if ($isApproved)
                    <button type="button" disabled
                        class="inline-flex cursor-not-allowed items-center gap-2 rounded-md bg-gray-400 px-4 py-2 text-sm font-semibold text-white opacity-60 shadow-sm">
                        Mechanical Test
                    </button>
                @else
                    <a href="{{ route('incomingbahanbaku.mechanicaltest', $incomingbahanbaku->id) }}"
                        class="inline-flex items-center gap-2 rounded-md bg-green-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-green-800">
                        Mechanical Test
                    </a>
                @endif
            </div>

        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-8 sm:px-6 lg:px-8">

            <div class="overflow-hidden border border-gray-200 bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 sm:p-8">
                    <div class="flex items-start justify-between">
                        <dl class="grid grid-cols-3 gap-x-8 gap-y-4 sm:grid-cols-4">
                            <div>
                                <dt class="text-sm font-medium italic text-gray-500">Nomor Inspeksi</dt>
                                <dd class="text-lg font-bold text-indigo-600">{{ $incomingbahanbaku->nomor_inspeksi }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium italic text-gray-500">Tanggal</dt>
                                <dd class="text-lg font-semibold text-gray-900">{{ $incomingbahanbaku->tanggal }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium italic text-gray-500">Jenis</dt>
                                <dd class="text-lg font-semibold text-gray-900">
                                    {{ $incomingbahanbaku->jenis == 'non_reguler' ? 'Non Reguler' : 'Reguler' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium italic text-gray-500">Supplier</dt>
                                <dd class="text-lg font-semibold text-gray-900">{{ $incomingbahanbaku->supplier->nama }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium italic text-gray-500">No PO</dt>
                                <dd class="text-lg font-semibold text-gray-900">{{ $incomingbahanbaku->no_po }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium italic text-gray-500">No SJ</dt>
                                <dd class="text-lg font-semibold text-gray-900">{{ $incomingbahanbaku->no_sj }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium italic text-gray-500">Jml Koil</dt>
                                <dd class="text-lg font-semibold text-gray-900">{{ $incomingbahanbaku->jml_koil }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium italic text-gray-500">D Kawat</dt>
                                <dd class="text-lg font-semibold text-gray-900">{{ $incomingbahanbaku->d_kawat }} mm
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium italic text-gray-500">Toleransi</dt>
                                <dd class="text-lg font-semibold text-gray-900">{{ $incomingbahanbaku->tol }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium italic text-gray-500">Jenis Kawat</dt>
                                <dd class="text-lg font-semibold text-gray-900">{{ $incomingbahanbaku->jenis_kawat }}
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="overflow-hidden border border-gray-200 bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-4 flex items-center gap-2">
                        <div class="rounded-lg bg-blue-100 p-2 text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800">Hasil Inspeksi Incoming Bahan Baku</h3>
                    </div>
                    <div class="overflow-x-auto rounded-lg border border-gray-200">
                        <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 font-semibold text-gray-900">No</th>
                                    <th class="px-4 py-3 text-center font-semibold text-gray-900">Aksi</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">Inspektor</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">No Koil</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">D1</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">D2</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">D3</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">Rata Rata</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">Dimensi</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">Visual</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">Description 1</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">Description 2</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">Lot Number</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">Gambar</th>
                                    <th class="px-4 py-3 text-center font-semibold text-gray-900">Created At</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($incomingbahanbaku->incomingbahanbakuinspeksi as $inc)
                                    <tr class="transition-colors hover:bg-gray-50">
                                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center justify-center gap-2">
                                                @if ($isApproved)
                                                    <span
                                                        class="flex cursor-not-allowed items-center justify-center rounded bg-gray-100 p-2 text-gray-400">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5" />
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                                                        </svg>
                                                    </span>
                                                    <span
                                                        class="flex cursor-not-allowed items-center justify-center rounded bg-gray-100 p-2 text-gray-400">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3" />
                                                        </svg>
                                                    </span>
                                                @else
                                                    <a href="{{ route('incomingbahanbaku.inspeksi.edit', ['incomingbahanbaku' => $incomingbahanbaku->id, 'inspeksi' => $inc->id]) }}"
                                                        class="flex items-center justify-center rounded bg-yellow-50 p-2 text-yellow-700 transition hover:bg-yellow-100">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5" />
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                                                        </svg>
                                                    </a>
                                                    <form
                                                        action="{{ route('incomingbahanbaku.inspeksi.destroy', $inc->id) }}"
                                                        method="POST" class="form-delete inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="flex items-center justify-center rounded bg-red-50 p-2 text-red-700 transition hover:bg-red-100">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                                fill="none" viewBox="0 0 24 24"
                                                                stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">{{ $inc->user->name ?? 'N/A' }}</td>
                                        <td class="px-4 py-3 font-semibold">{{ $inc->no_koil }}</td>
                                        <td class="px-4 py-3">{{ $inc->d1 }}</td>
                                        <td class="px-4 py-3">{{ $inc->d2 }}</td>
                                        <td class="px-4 py-3">{{ $inc->d3 }}</td>
                                        <td class="px-4 py-3 font-medium text-indigo-600">{{ $inc->rata_rata }}</td>
                                        <td class="px-4 py-3">
                                            <span
                                                class="{{ $inc->dimensi === 'OK' ? 'text-green-800 bg-green-200' : 'text-yellow-800 bg-yellow-200' }} inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold">
                                                {{ $inc->dimensi }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span
                                                class="{{ $inc->visual === 'OK' ? 'text-green-800 bg-green-200' : 'text-yellow-800 bg-yellow-200' }} inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold">
                                                {{ $inc->visual }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-gray-600">{{ $inc->description1 }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $inc->description2 }}</td>
                                        <td class="px-4 py-3">
                                            @if ($inc->lot_number)
                                                <span
                                                    class="inline-flex items-center rounded-full bg-blue-200 px-2 py-1 text-xs font-semibold text-blue-800">
                                                    {{ $inc->lot_number }}
                                                </span>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            <button type="button"
                                                class="text-sm font-semibold text-indigo-600 hover:underline"
                                                onclick="toggleImage({{ $inc->id }})">
                                                Lihat Gambar
                                            </button>
                                        </td>
                                        <td class="px-4 py-3 text-center text-xs text-gray-500">{{ $inc->created_at }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="15" class="px-4 py-8 text-center italic text-gray-400">Belum
                                            ada data Inspeksi Incoming Bahan Baku.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="overflow-hidden border border-gray-200 bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-4 flex items-center gap-2">
                        <div class="rounded-lg bg-green-100 p-2 text-green-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800">Hasil Mechanical Test</h3>
                        <a href="{{ route('incomingbahanbaku.mechanical_test.standard.edit', ['incoming_bahan_baku_id' => $incomingbahanbaku->id]) }}"
                            class="ml-auto inline-flex items-center gap-1 rounded-md border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Pengaturan Standard
                        </a>
                    </div>

                    <div class="overflow-x-auto rounded-lg border border-gray-200">
                        <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 font-semibold text-gray-900">No</th>
                                    <th class="px-4 py-3 text-center font-semibold text-gray-900">Aksi</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">Status</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">Inspektor</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">No Koil</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">Hasil Tensile</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">Hasil Coating Weight</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">Hasil Lilit</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">Hasil Puntir</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">Description 1</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">Description 2</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">Lot Number</th>
                                    <th class="px-4 py-3 font-semibold text-gray-900">Gambar</th>
                                    <th class="px-4 py-3 text-center font-semibold text-gray-900">Created At</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($incomingbahanbaku->mechanicalTests as $test)
                                    <tr class="transition-colors hover:bg-gray-50">
                                        <td class="px-4 py-3">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center justify-center gap-2">
                                                @if ($isApproved)
                                                    <span
                                                        class="flex cursor-not-allowed items-center justify-center rounded bg-gray-100 p-2 text-gray-400">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5" />
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                                                        </svg>
                                                    </span>
                                                    <span
                                                        class="flex cursor-not-allowed items-center justify-center rounded bg-gray-100 p-2 text-gray-400">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3" />
                                                        </svg>
                                                    </span>
                                                @else
                                                    <a href="{{ route('incomingbahanbaku.mechanical_test.edit', ['incomingbahanbaku' => $incomingbahanbaku->id, 'mechanicalTest' => $test->id]) }}"
                                                        class="flex items-center justify-center rounded bg-yellow-50 p-2 text-yellow-700 transition hover:bg-yellow-100">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5" />
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                                                        </svg>
                                                    </a>
                                                    <form
                                                        action="{{ route('incomingbahanbaku.mechanical_test.destroy', $test->id) }}"
                                                        method="POST" class="form-delete inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="flex items-center justify-center rounded bg-red-50 p-2 text-red-700 transition hover:bg-red-100">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                                fill="none" viewBox="0 0 24 24"
                                                                stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span
                                                class="{{ $test->status === 'OK' ? 'text-green-800 bg-green-200' : 'text-yellow-800 bg-yellow-200' }} inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold">
                                                {{ $test->status ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">{{ $test->user->name ?? 'N/A' }}</td>
                                        <td class="px-4 py-3 font-semibold">{{ $test->nomor_koil }}</td>
                                        <td class="px-4 py-3 font-medium">
                                            {{ $test->hasil_tensile }} Mpa
                                            <div class="text-xs font-normal text-gray-400">
                                                Std: {{ $test->standard_tensile ?: ($standard->standard_tensile ?: '-') }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            {{ $test->hasil_coatingweight }} g/m<sup>2</sup>
                                            <div class="text-xs text-gray-400">
                                                Std: {{ $test->standard_coatingweight ?: ($standard->standard_coatingweight ?: '-') }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span
                                                class="{{ $test->hasil_lilit === 'OK' ? 'text-green-800 bg-green-200' : 'text-red-800 bg-red-200' }} inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold">
                                                {{ $test->hasil_lilit }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            {{ $test->hasil_puntir }} kali
                                            <div class="text-xs text-gray-400">
                                                Std: {{ $test->standard_puntir ?: ($standard->standard_puntir ?: '-') }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-gray-600">{{ $test->description1 }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $test->description2 }}</td>
                                        <td class="px-4 py-3">
                                            @if ($test->lot_number)
                                                <span
                                                    class="inline-flex items-center rounded-full bg-blue-200 px-2 py-1 text-xs font-semibold text-blue-800">
                                                    {{ $test->lot_number }}
                                                </span>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            <button type="button"
                                                class="text-sm font-semibold text-indigo-600 hover:underline"
                                                onclick="toggleImage2({{ $test->id }})">
                                                Lihat Gambar
                                            </button>
                                        </td>
                                        <td class="px-4 py-3 text-center text-xs text-gray-500">
                                            {{ $test->created_at }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="14" class="px-4 py-8 text-center italic text-gray-400">Belum
                                            ada data Mechanical Test.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    @foreach ($incomingbahanbaku->incomingbahanbakuinspeksi as $inc)
        <div id="image-{{ $inc->id }}"
            class="fixed inset-0 z-50 flex hidden items-center justify-center bg-gray-900 bg-opacity-50">
            <div class="max-h-[80vh] w-3/4 overflow-y-auto rounded-lg bg-white p-6 shadow-lg">
                <h3 class="mb-4 text-lg font-semibold text-gray-800">Gambar Incoming No Koil: <span
                        class="text-indigo-600">{{ $inc->no_koil }}</span></h3>
                @if ($inc->files)
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        @foreach ($inc->files as $file)
                            @php $ext = pathinfo($file, PATHINFO_EXTENSION); @endphp
                            @if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'webp']))
                                <img src="{{ asset('storage/' . $file) }}" alt="Incoming Image"
                                    class="h-64 w-full rounded border object-contain shadow-sm" />
                            @else
                                <a href="{{ asset('storage/' . $file) }}" target="_blank"
                                    class="flex items-center justify-center rounded border bg-gray-50 p-4 font-medium text-indigo-600 hover:underline">
                                    Lihat File ({{ strtoupper($ext) }})
                                </a>
                            @endif
                        @endforeach
                    </div>
                @else
                    <p class="italic text-gray-400">Tidak ada file yang diupload.</p>
                @endif
                <div class="mt-6 text-right">
                    <button onclick="toggleImage({{ $inc->id }})"
                        class="rounded-md bg-gray-200 px-4 py-2 font-medium text-gray-700 transition hover:bg-gray-300">Tutup</button>
                </div>
            </div>
        </div>
    @endforeach

    @foreach ($incomingbahanbaku->mechanicalTests as $test)
        <div id="image2-{{ $test->id }}"
            class="fixed inset-0 z-50 flex hidden items-center justify-center bg-gray-900 bg-opacity-50">
            <div class="max-h-[80vh] w-3/4 overflow-y-auto rounded-lg bg-white p-6 shadow-lg">
                <h3 class="mb-4 text-lg font-semibold text-gray-800">Gambar Mechanical Test No Koil: <span
                        class="text-green-700">{{ $test->nomor_koil }}</span></h3>
                @if ($test->files)
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        @foreach ($test->files as $file)
                            @php
                                $actualFile = is_array($file) ? $file[0] ?? '' : $file;
                                $ext = !empty($actualFile) ? pathinfo((string) $actualFile, PATHINFO_EXTENSION) : '';
                            @endphp

                            @if (!empty($actualFile))
                                @if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'webp']))
                                    <img src="{{ asset('storage/' . $actualFile) }}" alt="Mechanical Test Image"
                                        class="h-64 w-full rounded border object-contain shadow-sm" />
                                @else
                                    <a href="{{ asset('storage/' . $actualFile) }}" target="_blank"
                                        class="flex items-center justify-center rounded border bg-gray-50 p-4 font-medium text-green-700 hover:underline">
                                        Lihat File ({{ strtoupper($ext) ?: 'DOC' }})
                                    </a>
                                @endif
                            @endif
                        @endforeach
                    </div>
                @endif
                <div class="mt-6 text-right">
                    <button onclick="toggleImage2({{ $test->id }})"
                        class="rounded-md bg-gray-200 px-4 py-2 font-medium text-gray-700 transition hover:bg-gray-300">Tutup</button>
                </div>
            </div>
        </div>
    @endforeach

    {{-- ==================== PRINT SECTION ==================== --}}
    <style>
        @media print {
            @page {
                size: landscape;
                margin: 10mm;
            }

            body * {
                visibility: hidden;
            }

            #print-section,
            #print-section * {
                visibility: visible;
            }

            #print-section {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            #print-section.hidden {
                display: block !important;
            }
        }
    </style>
    <div id="print-section" class="hidden">
        {{-- Header --}}
        <table width="100%" cellpadding="5" cellspacing="0"
            style="border-collapse: collapse; margin-bottom: 10px;">
            <tr>
                <td style="width: 20%; vertical-align: middle;">
                    <img src="{{ asset('img/logobeva.png') }}" alt="Logo" style="height: 60px; width: auto;" />
                </td>
                <td style="width: 60%; vertical-align: middle; text-align: center;">
                    <h1 style="font-size: 18pt; font-weight: bold; margin: 0; font-family: Arial, sans-serif;">LAPORAN
                        INSPEKSI INCOMING BAHAN BAKU</h1>
                </td>
                <td
                    style="width: 20%; vertical-align: top; text-align: right; font-family: Arial, sans-serif; font-size: 11pt;">
                    <table cellpadding="3" cellspacing="0" style="border: 1px solid #000; margin-left: auto;">
                        <tr>
                            <td style="font-weight: bold; font-size: 10pt;">BM-F-QC-17 R00</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <hr style="border: 1px solid #000; margin-bottom: 15px;">

        {{-- Data Header --}}
        <table width="100%" cellpadding="5" cellspacing="0"
            style="border-collapse: collapse; margin-bottom: 20px; font-family: Arial, sans-serif; font-size: 11pt;">
            <tr>
                <td style="width: 20%; font-weight: bold;">Tanggal</td>
                <td style="width: 30%;">: {{ now()->format('d/m/Y') }}</td>
                <td style="width: 20%; font-weight: bold;">No Inspeksi</td>
                <td style="width: 30%;">: {{ $incomingbahanbaku->nomor_inspeksi }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold;">Supplier</td>
                <td>: {{ $incomingbahanbaku->supplier->nama }}</td>
                <td style="font-weight: bold;">No PO</td>
                <td>: {{ $incomingbahanbaku->no_po }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold;">No SJ</td>
                <td>: {{ $incomingbahanbaku->no_sj }}</td>
                <td style="font-weight: bold;">Jml Koil</td>
                <td>: {{ $incomingbahanbaku->jml_koil }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold;">D Kawat</td>
                <td>: {{ $incomingbahanbaku->d_kawat }} mm</td>
                <td style="font-weight: bold;">Toleransi</td>
                <td>: {{ $incomingbahanbaku->tol }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold;">Jenis</td>
                <td>: {{ $incomingbahanbaku->jenis == 'non_reguler' ? 'Non Reguler' : 'Reguler' }}</td>
                <td style="font-weight: bold;">Jenis Kawat</td>
                <td>: {{ $incomingbahanbaku->jenis_kawat }}</td>
            </tr>
        </table>

        {{-- Tabel Inspeksi --}}
        <div style="margin-bottom: 20px;">
            <h3 style="font-family: Arial, sans-serif; font-size: 12pt; font-weight: bold; margin-bottom: 8px;">Hasil
                Inspeksi Incoming Bahan Baku</h3>
            <table width="100%" cellpadding="4" cellspacing="0"
                style="border-collapse: collapse; font-family: Arial, sans-serif; font-size: 9pt; border: 1px solid #000;">
                <thead>
                    <tr style="background-color: #f0f0f0;">
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 3%;">No</th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 10%;">Inspektor
                        </th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 8%;">No Koil</th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 6%;">D1</th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 6%;">D2</th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 6%;">D3</th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 8%;">Rata Rata</th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 7%;">Dimensi</th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 7%;">Visual</th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 12%;">Description 1
                        </th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 12%;">Description 2
                        </th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 10%;">Lot Number
                        </th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 8%;">Created At
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($incomingbahanbaku->incomingbahanbakuinspeksi as $inc)
                        <tr>
                            <td style="border: 1px solid #000; padding: 4px; text-align: center;">
                                {{ $loop->iteration }}</td>
                            <td style="border: 1px solid #000; padding: 4px;">{{ $inc->user->name ?? 'N/A' }}</td>
                            <td style="border: 1px solid #000; padding: 4px;">{{ $inc->no_koil }}</td>
                            <td style="border: 1px solid #000; padding: 4px; text-align: center;">{{ $inc->d1 }}
                            </td>
                            <td style="border: 1px solid #000; padding: 4px; text-align: center;">{{ $inc->d2 }}
                            </td>
                            <td style="border: 1px solid #000; padding: 4px; text-align: center;">{{ $inc->d3 }}
                            </td>
                            <td style="border: 1px solid #000; padding: 4px; text-align: center;">
                                {{ $inc->rata_rata }}</td>
                            <td style="border: 1px solid #000; padding: 4px; text-align: center;">
                                {{ $inc->dimensi }}</td>
                            <td style="border: 1px solid #000; padding: 4px; text-align: center;">{{ $inc->visual }}
                            </td>
                            <td style="border: 1px solid #000; padding: 4px;">{{ $inc->description1 }}</td>
                            <td style="border: 1px solid #000; padding: 4px;">{{ $inc->description2 }}</td>
                            <td style="border: 1px solid #000; padding: 4px; text-align: center;">
                                {{ $inc->lot_number ?? '-' }}</td>
                            <td style="border: 1px solid #000; padding: 4px; text-align: center;">
                                {{ \Carbon\Carbon::parse($inc->created_at)->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="13"
                                style="border: 1px solid #000; padding: 8px; text-align: center; font-style: italic;">
                                Belum ada data Inspeksi Incoming Bahan Baku</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tabel Mechanical Test --}}
        @php
            $firstMechanical = $incomingbahanbaku->mechanicalTests->first();
            $printStandardTensile = ($firstMechanical?->standard_tensile) ?: $standard->standard_tensile;
            $printStandardCoating = ($firstMechanical?->standard_coatingweight) ?: $standard->standard_coatingweight;
            $printStandardPuntir = ($firstMechanical?->standard_puntir) ?: $standard->standard_puntir;
        @endphp
        <div style="margin-bottom: 20px;">
            <h3 style="font-family: Arial, sans-serif; font-size: 12pt; font-weight: bold; margin-bottom: 8px;">Hasil
                Mechanical Test</h3>
            <table width="100%" cellpadding="4" cellspacing="0"
                style="border-collapse: collapse; font-family: Arial, sans-serif; font-size: 9pt; border: 1px solid #000;">
                <thead>
                    <tr style="background-color: #f0f0f0;">
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 3%;">No</th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 7%;">Status</th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 10%;">Inspektor
                        </th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 8%;">No Koil</th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 10%;">Hasil Tensile
                            @if ($printStandardTensile)
                                <br><small style="font-weight: normal;">({{ $printStandardTensile }})</small>
                            @endif
                        </th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 10%;">Coating
                            Weight
                            @if ($printStandardCoating)
                                <br><small style="font-weight: normal;">({{ $printStandardCoating }})</small>
                            @endif
                        </th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 8%;">Hasil Lilit
                        </th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 8%;">Hasil Puntir
                            @if ($printStandardPuntir)
                                <br><small style="font-weight: normal;">({{ $printStandardPuntir }})</small>
                            @endif
                        </th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 12%;">Description 1
                        </th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 12%;">Description 2
                        </th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 10%;">Lot Number
                        </th>
                        <th style="border: 1px solid #000; padding: 5px; text-align: center; width: 8%;">Created At
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($incomingbahanbaku->mechanicalTests as $test)
                        <tr>
                            <td style="border: 1px solid #000; padding: 4px; text-align: center;">
                                {{ $loop->iteration }}</td>
                            <td style="border: 1px solid #000; padding: 4px; text-align: center;">
                                {{ $test->status ?? 'N/A' }}</td>
                            <td style="border: 1px solid #000; padding: 4px;">{{ $test->user->name ?? 'N/A' }}</td>
                            <td style="border: 1px solid #000; padding: 4px;">{{ $test->nomor_koil }}</td>
                            <td style="border: 1px solid #000; padding: 4px; text-align: center;">
                                {{ $test->hasil_tensile }} Mpa</td>
                            <td style="border: 1px solid #000; padding: 4px; text-align: center;">
                                {{ $test->hasil_coatingweight }} g/m<sup>2</sup></td>
                            <td style="border: 1px solid #000; padding: 4px; text-align: center;">
                                {{ $test->hasil_lilit }}</td>
                            <td style="border: 1px solid #000; padding: 4px; text-align: center;">
                                {{ $test->hasil_puntir }} kali</td>
                            <td style="border: 1px solid #000; padding: 4px;">{{ $test->description1 }}</td>
                            <td style="border: 1px solid #000; padding: 4px;">{{ $test->description2 }}</td>
                            <td style="border: 1px solid #000; padding: 4px; text-align: center;">
                                {{ $test->lot_number ?? '-' }}</td>
                            <td style="border: 1px solid #000; padding: 4px; text-align: center;">
                                {{ \Carbon\Carbon::parse($test->created_at)->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12"
                                style="border: 1px solid #000; padding: 8px; text-align: center; font-style: italic;">
                                Belum ada data Mechanical Test</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tanda Tangan --}}
        <table width="100%" cellpadding="10" cellspacing="0"
            style="border-collapse: collapse; font-family: Arial, sans-serif; font-size: 11pt; margin-top: 40px;">
            <tr>
                <td style="width: 50%; vertical-align: top;">
                    <p style="margin: 0 0 5px 0; font-weight: bold;">Dibuat oleh:</p>
                    <br><br><br>
                    <p style="margin: 0; border-top: 1px solid #000; width: 200px; padding-top: 5px;">
                        {{ $incomingbahanbaku->incomingbahanbakuinspeksi->first()->user->name ?? '.................' }}
                    </p>
                    <p style="margin: 2px 0 0 0; font-style: italic;">Inspektor</p>
                </td>
                <td style="width: 50%; vertical-align: top;">
                    <p style="margin: 0 0 5px 0; font-weight: bold;">Disetujui Oleh:</p>
                    <br><br><br>
                    <p style="margin: 0; border-top: 1px solid #000; width: 200px; padding-top: 5px;">
                        {{-- {{ $incomingbahanbaku->approver->name ?? '.................' }}</p> --}}
                        M Zuhdi</p>
                    <p style="margin: 2px 0 0 0; font-style: italic;">Supervisor / Manager</p>
                </td>
            </tr>
        </table>
    </div>
    {{-- ==================== END PRINT SECTION ==================== --}}

    {{-- section approval --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="p-6">
            <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                <!-- Left -->
                <div class="flex items-start gap-4">
                    <div
                        class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-green-100 to-emerald-50 text-green-600 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">
                            Approval Incoming Bahan Baku
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Review data inspeksi sebelum melakukan approval.
                        </p>
                    </div>
                </div>
                <!-- Middle + Right -->
                <div class="flex items-center gap-4">
                    <!-- Status -->
                    @if ($incomingbahanbaku->isApproved())
                        <span
                            class="inline-flex items-center gap-2 rounded-full border border-green-200 bg-green-50 px-4 py-2 text-sm font-semibold text-green-700">
                            <span class="h-2.5 w-2.5 rounded-full bg-green-500"></span>
                            Approved
                        </span>
                    @else
                        <span
                            class="inline-flex items-center gap-2 rounded-full border border-yellow-200 bg-yellow-50 px-4 py-2 text-sm font-semibold text-yellow-700">
                            <span class="h-2.5 w-2.5 rounded-full bg-yellow-500"></span>
                            Waiting Approval
                        </span>
                    @endif
                    <!-- Button -->
                    @if (in_array(auth()->user()->role, ['supervisor', 'manager', 'administrator']))
                        <form id="approval-form-{{ $incomingbahanbaku->id }}"
                            action="{{ route('incomingbahanbaku.toggle', $incomingbahanbaku->id) }}" method="POST"
                            class="hidden">
                            @csrf
                            @method('PATCH')
                        </form>
                        <button type="button"
                            onclick="confirmApproval({{ $incomingbahanbaku->id }}, '{{ $incomingbahanbaku->isApproved() ? 'unapprove' : 'approve' }}')"
                            class="{{ $incomingbahanbaku->isApproved()
                                ? 'bg-orange-500 text-white hover:bg-orange-600'
                                : 'bg-green-600 text-white hover:bg-green-700' }} inline-flex items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold shadow-sm transition">
                            @if ($incomingbahanbaku->isApproved())
                                <span class="text-base">↺</span>
                                Unapprove
                            @else
                                <span class="text-base">✓</span>
                                Approve
                            @endif
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleImage(id) {
            const modal = document.getElementById('image-' + id);
            if (modal) modal.classList.toggle('hidden');
        }

        function toggleImage2(id) {
            const modal = document.getElementById('image2-' + id);
            if (modal) modal.classList.toggle('hidden');
        }

        function printInspeksi() {
            window.print();
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
            });
        @endif

        function confirmApproval(id, type) {
            let isUnapprove = type === 'unapprove';

            Swal.fire({
                title: isUnapprove ? 'Batalkan approval?' : 'Approve data?',
                text: isUnapprove ?
                    "Status akan kembali ke Pending." : "Data akan disetujui.",
                icon: isUnapprove ? 'warning' : 'question',
                showCancelButton: true,
                confirmButtonColor: isUnapprove ? '#f97316' : '#16a34a',
                cancelButtonColor: '#4f46e5',
                confirmButtonText: isUnapprove ? 'Ya, Unapprove!' : 'Ya, Approve!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('approval-form-' + id).submit();
                }
            })
        }

        document.querySelectorAll('.form-delete').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Yakin hapus data?',
                    text: "Data pemeriksaan item ini tidak bisa dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
</x-app-layout>
