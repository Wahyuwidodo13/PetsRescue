
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F7F6F0] py-10">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

        {{-- TOMBOL KEMBALI --}}
        <a href="{{ route('reports.map') }}"
           class="mb-7 inline-flex items-center gap-2 text-sm font-semibold text-[#315C46] transition hover:text-[#252A26]">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke Peta Laporan
        </a>

        {{-- JUDUL --}}
        <div class="mb-8">
            <span class="text-sm font-bold uppercase tracking-wider text-[#315C46]">
                Informasi Laporan
            </span>

            <h1 class="mt-2 text-3xl font-extrabold text-[#252A26] sm:text-4xl">
                Detail Laporan Hewan
            </h1>

            <p class="mt-2 text-gray-600">
                Informasi lengkap mengenai hewan yang dilaporkan melalui PetRescue.
            </p>
        </div>

        <div class="grid gap-8 lg:grid-cols-3">

            {{-- BAGIAN UTAMA --}}
            <div class="space-y-7 lg:col-span-2">

                {{-- FOTO HEWAN --}}
                <div class="overflow-hidden rounded-3xl bg-white shadow-sm">
                    @if ($report->primaryPhoto)
                        <img
                            src="{{ asset('storage/' . $report->primaryPhoto->photo_path) }}"
                            alt="{{ $report->title }}"
                            class="h-[300px] w-full object-cover sm:h-[430px]"
                        >
                    @elseif ($report->photos->isNotEmpty())
                        <img
                            src="{{ asset('storage/' . $report->photos->first()->photo_path) }}"
                            alt="{{ $report->title }}"
                            class="h-[300px] w-full object-cover sm:h-[430px]"
                        >
                    @else
                        <div class="flex h-[300px] items-center justify-center bg-[#E8F2EA] sm:h-[430px]">
                            <div class="text-center text-[#315C46]">
                                <svg class="mx-auto h-16 w-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M3 16l5-5 4 4 4-6 5 7H3z"/>
                                    <circle cx="8.5" cy="7.5" r="1.5" stroke-width="1.5"/>
                                </svg>
                                <p class="mt-3 font-semibold">Belum ada foto hewan</p>
                            </div>
                        </div>
                    @endif

                    {{-- FOTO TAMBAHAN --}}
                    @if ($report->photos->count() > 1)
                        <div class="grid grid-cols-3 gap-3 p-4 sm:grid-cols-4">
                            @foreach ($report->photos as $photo)
                                <img
                                    src="{{ asset('storage/' . $photo->photo_path) }}"
                                    alt="Foto tambahan {{ $loop->iteration }}"
                                    class="h-24 w-full rounded-xl object-cover"
                                >
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- INFORMASI HEWAN --}}
                <div class="rounded-3xl bg-white p-6 shadow-sm sm:p-8">
                    <div class="mb-5 flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">
                                Judul Laporan
                            </p>

                            <h2 class="mt-1 text-2xl font-extrabold text-[#252A26]">
                                {{ $report->title }}
                            </h2>
                        </div>

                        @php
                            $status = [
                                'perlu_penanganan' => [
                                    'label' => 'Perlu Penanganan',
                                    'class' => 'bg-red-50 text-red-700',
                                ],
                                'dalam_proses' => [
                                    'label' => 'Dalam Proses',
                                    'class' => 'bg-yellow-50 text-yellow-700',
                                ],
                                'tertangani' => [
                                    'label' => 'Sudah Tertangani',
                                    'class' => 'bg-green-50 text-green-700',
                                ],
                            ][$report->handling_status] ?? [
                                'label' => 'Belum Diketahui',
                                'class' => 'bg-gray-100 text-gray-600',
                            ];
                        @endphp

                        <span class="rounded-full px-4 py-2 text-xs font-bold {{ $status['class'] }}">
                            {{ $status['label'] }}
                        </span>
                    </div>

                    <div class="grid gap-5 border-t border-gray-100 pt-6 sm:grid-cols-2">

                        <div>
                            <p class="text-sm text-gray-500">Jenis Hewan</p>
                            <p class="mt-1 font-bold text-[#252A26]">
                                {{ $report->animal_type }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Nama Hewan</p>
                            <p class="mt-1 font-bold text-[#252A26]">
                                {{ $report->animal_name ?: 'Tidak diketahui' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Warna Hewan</p>
                            <p class="mt-1 font-bold text-[#252A26]">
                                {{ $report->color ?: 'Tidak diketahui' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Kondisi Hewan</p>
                            <p class="mt-1 font-bold capitalize text-[#252A26]">
                                {{ str_replace('_', ' ', $report->condition) }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-7 border-t border-gray-100 pt-6">
                        <h3 class="mb-3 font-bold text-[#252A26]">
                            Deskripsi Laporan
                        </h3>

                        <p class="whitespace-pre-line leading-7 text-gray-600">
                            {{ $report->description }}
                        </p>
                    </div>
                </div>

                {{-- INFORMASI LOKASI --}}
                <div class="rounded-3xl bg-white p-6 shadow-sm sm:p-8">
                    <h3 class="mb-5 text-xl font-extrabold text-[#252A26]">
                        Lokasi Penemuan
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-500">Nama Lokasi</p>
                            <p class="mt-1 font-semibold text-[#252A26]">
                                {{ $report->location_name }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Alamat Lengkap</p>
                            <p class="mt-1 leading-7 text-[#252A26]">
                                {{ $report->address }}, {{ $report->city }}
                            </p>
                        </div>
                    </div>

                    @if ($report->google_maps_url)
                        <a href="{{ $report->google_maps_url }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="mt-6 inline-flex items-center gap-2 rounded-xl bg-[#315C46] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#254735]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Buka di Google Maps
                        </a>
                    @else
                        <p class="mt-5 text-sm text-gray-500">
                            Koordinat lokasi belum tersedia.
                        </p>
                    @endif
                </div>
            </div>

            {{-- SIDEBAR --}}
            <div class="space-y-6">

                {{-- INFORMASI PELAPOR --}}
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <h3 class="mb-5 font-extrabold text-[#252A26]">
                        Informasi Pelapor
                    </h3>

                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#E8F2EA] text-lg font-extrabold text-[#315C46]">
                            {{ strtoupper(substr($report->user->name ?? 'P', 0, 1)) }}
                        </div>

                        <div class="min-w-0">
                            <p class="truncate font-bold text-[#252A26]">
                                {{ $report->user->name ?? 'Pengguna PetRescue' }}
                            </p>
                            <p class="text-xs text-gray-500">
                                Pelapor
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 border-t border-gray-100 pt-5">
                        <p class="text-sm text-gray-500">
                            Tanggal Laporan
                        </p>

                        <p class="mt-1 font-semibold text-[#252A26]">
                            {{ $report->created_at->translatedFormat('d F Y, H:i') }}
                        </p>
                    </div>
                </div>

                {{-- STATUS VERIFIKASI --}}
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <h3 class="mb-4 font-extrabold text-[#252A26]">
                        Status Verifikasi
                    </h3>

                    <div class="flex items-center gap-3 rounded-2xl bg-green-50 p-4">
                        <svg class="h-6 w-6 shrink-0 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>

                        <div>
                            <p class="font-bold text-green-700">
                                Terverifikasi
                            </p>
                            <p class="text-xs text-green-600">
                                Laporan telah diverifikasi.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- CTA --}}
                <div class="rounded-3xl bg-[#315C46] p-6 text-white">
                    <h3 class="text-lg font-extrabold">
                        Ingin membantu hewan ini?
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-white/80">
                        Bantu sebarkan informasi laporan ini agar lebih banyak orang mengetahui kondisinya.
                    </p>

                    <button
                        type="button"
                        onclick="navigator.clipboard.writeText(window.location.href)"
                        class="mt-5 w-full rounded-xl bg-white px-4 py-3 text-sm font-bold text-[#315C46] transition hover:bg-[#F7F6F0]">
                        Salin Tautan Laporan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
