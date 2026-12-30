@extends('layouts.app')

@section('title', 'Semua Laporan Hewan - PetRescue')

@section('content')
<main class="min-h-screen bg-[#F7F6F0]">

    {{-- HEADER HALAMAN --}}
    <section class="border-b border-gray-100 bg-white">
        <div class="mx-auto max-w-7xl px-6 py-10">
            <div class="mb-5 flex items-center gap-2 text-sm text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-[#315C46]">
                    Beranda
                </a>
                <span>›</span>
                <span class="font-medium text-[#315C46]">Semua Laporan</span>
            </div>

            <h1 class="text-3xl font-extrabold text-[#252A26] md:text-4xl">
                Laporan Hewan
            </h1>

            <p class="mt-3 max-w-2xl text-gray-600">
                Temukan laporan hewan yang telah diverifikasi dan lihat
                informasi lengkap mengenai kondisi serta lokasinya.
            </p>

            {{-- FORM PENCARIAN --}}
            <form action="{{ route('reports.index') }}" method="GET"
                class="mt-7 flex max-w-2xl overflow-hidden rounded-full border border-gray-200 bg-white shadow-sm">

                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari judul, jenis hewan, atau lokasi..."
                    class="w-full px-5 py-3 text-sm outline-none"
                >

                <button type="submit"
                    class="bg-[#315C46] px-7 text-sm font-semibold text-white transition hover:bg-[#254936]">
                    Cari
                </button>
            </form>
        </div>
    </section>

    {{-- DAFTAR LAPORAN --}}
    <section class="mx-auto max-w-7xl px-6 py-10">

        {{-- FILTER --}}
        <div class="mb-7 flex flex-wrap items-center gap-3">

            <span class="text-sm font-bold text-[#252A26]">
                Status:
            </span>

            <a href="{{ route('reports.index', request()->except(['status', 'page'])) }}"
                class="rounded-full px-4 py-2 text-sm font-semibold transition
                {{ !request('status') ? 'bg-[#315C46] text-white' : 'bg-white text-gray-600 hover:bg-gray-100' }}">
                Semua
            </a>

            <a href="{{ route('reports.index', array_merge(request()->except('page'), ['status' => 'perlu_penanganan'])) }}"
                class="rounded-full px-4 py-2 text-sm transition
                {{ request('status') === 'perlu_penanganan' ? 'bg-orange-100 font-semibold text-orange-700' : 'bg-white text-gray-600 hover:bg-gray-100' }}">
                Perlu Penanganan
            </a>

            <a href="{{ route('reports.index', array_merge(request()->except('page'), ['status' => 'dalam_proses'])) }}"
                class="rounded-full px-4 py-2 text-sm transition
                {{ request('status') === 'dalam_proses' ? 'bg-blue-100 font-semibold text-blue-700' : 'bg-white text-gray-600 hover:bg-gray-100' }}">
                Dalam Proses
            </a>

            <a href="{{ route('reports.index', array_merge(request()->except('page'), ['status' => 'tertangani'])) }}"
                class="rounded-full px-4 py-2 text-sm transition
                {{ request('status') === 'tertangani' ? 'bg-green-100 font-semibold text-green-700' : 'bg-white text-gray-600 hover:bg-gray-100' }}">
                Tertangani
            </a>
        </div>

        <div class="mb-5 flex items-center justify-between">
            <p class="text-sm text-gray-600">
                Menampilkan
                <span class="font-bold text-[#252A26]">{{ $reports->total() }}</span>
                laporan terverifikasi
            </p>
        </div>

        {{-- KARTU LAPORAN --}}
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

            @forelse ($reports as $report)

                @php
                    $statusInfo = [
                        'perlu_penanganan' => [
                            'label' => 'Perlu Penanganan',
                            'class' => 'bg-orange-100 text-orange-700',
                        ],
                        'dalam_proses' => [
                            'label' => 'Dalam Proses',
                            'class' => 'bg-blue-100 text-blue-700',
                        ],
                        'tertangani' => [
                            'label' => 'Tertangani',
                            'class' => 'bg-green-100 text-green-700',
                        ],
                    ][$report->handling_status] ?? [
                        'label' => 'Belum diketahui',
                        'class' => 'bg-gray-100 text-gray-600',
                    ];
                @endphp

                <article class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                    {{-- FOTO --}}
                    @if ($report->primaryPhoto)
                        <img
                            src="{{ asset('storage/' . $report->primaryPhoto->photo_path) }}"
                            alt="{{ $report->title }}"
                            class="h-52 w-full object-cover"
                        >
                    @else
                        <div class="flex h-52 items-center justify-center bg-[#E8F1E8] text-5xl">
                            🐾
                        </div>
                    @endif

                    <div class="p-5">

                        <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold {{ $statusInfo['class'] }}">
                            {{ $statusInfo['label'] }}
                        </span>

                        <h2 class="mt-3 line-clamp-2 text-lg font-extrabold text-[#252A26]">
                            {{ $report->title }}
                        </h2>

                        <p class="mt-2 text-sm text-gray-500">
                            {{ $report->animal_type }}
                            @if ($report->animal_name)
                                · {{ $report->animal_name }}
                            @endif
                        </p>

                        <p class="mt-3 flex items-start gap-2 text-sm text-gray-600">
                            <span class="text-[#315C46]">📍</span>
                            <span>
                                {{ $report->location_name }}, {{ $report->city }}
                            </span>
                        </p>

                        <div class="mt-4 flex items-center justify-between border-t border-gray-100 pt-4">

                            <span class="text-xs text-gray-500">
                                {{ $report->created_at->diffForHumans() }}
                            </span>

                            <a href="{{ route('reports.show', $report->id) }}"
                                class="text-sm font-bold text-[#315C46] transition hover:text-[#252A26]">
                                Lihat Detail →
                            </a>

                        </div>

                    </div>
                </article>

            @empty

                <div class="col-span-full rounded-2xl bg-white px-6 py-16 text-center">
                    <div class="mb-4 text-5xl">🐾</div>

                    <h2 class="text-xl font-bold text-[#252A26]">
                        Belum ada laporan ditemukan
                    </h2>

                    <p class="mt-2 text-sm text-gray-500">
                        Coba gunakan kata kunci atau filter yang berbeda.
                    </p>

                    <a href="{{ route('reports.index') }}"
                        class="mt-5 inline-flex rounded-full bg-[#315C46] px-6 py-3 text-sm font-semibold text-white hover:bg-[#254936]">
                        Lihat Semua Laporan
                    </a>
                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        @if ($reports->hasPages())
            <div class="mt-9">
                {{ $reports->links() }}
            </div>
        @endif

    </section>
</main>
@endsection
