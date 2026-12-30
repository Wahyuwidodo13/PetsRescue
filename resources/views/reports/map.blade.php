
@extends('layouts.app')

@section('title', 'Peta Laporan Hewan - PetRescue')

@section('content')

{{-- LEAFLET MAP --}}
<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>

<style>
    #report-map {
        width: 100%;
        height: 430px;
        z-index: 1;
    }

    .report-scroll::-webkit-scrollbar {
        width: 5px;
    }

    .report-scroll::-webkit-scrollbar-thumb {
        background: #cbd5ce;
        border-radius: 10px;
    }

    .leaflet-popup-content-wrapper {
        border-radius: 14px;
    }

    .leaflet-popup-content {
        margin: 12px;
    }
</style>

<main class="bg-white">

    {{-- HERO --}}
    <section class="relative overflow-hidden border-b border-gray-100">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-8 px-6 py-10 lg:grid-cols-2 lg:py-12">

            <div class="relative z-10">

                <div class="mb-5 flex items-center gap-2 text-sm text-gray-500">
                    <a href="{{ route('home') }}" class="hover:text-[#315C46]">
                        Beranda
                    </a>

                    <span>›</span>

                    <span class="font-medium text-[#315C46]">
                        Peta Laporan
                    </span>
                </div>

                <h1 class="text-3xl font-extrabold leading-tight text-[#252A26] md:text-5xl">
                    Peta Laporan Hewan
                </h1>

                <p class="mt-4 max-w-lg text-base text-gray-600 md:text-lg">
                    Temukan lokasi laporan hewan yang telah terverifikasi
                    dan bantu mereka mendapatkan pertolongan.
                </p>

                {{-- PENCARIAN --}}
                <form
                    action="{{ route('reports.map') }}"
                    method="GET"
                    class="mt-6 flex max-w-xl overflow-hidden rounded-full border border-gray-200 bg-white shadow-sm"
                >

                    <div class="flex items-center pl-5 text-[#315C46]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-width="2"
                                d="m16 16 4 4"/>
                        </svg>
                    </div>

                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari lokasi, kota, atau jenis hewan..."
                        class="w-full px-3 py-3 text-sm text-gray-700 outline-none"
                    >

                    <button
                        type="submit"
                        class="bg-[#315C46] px-6 text-white transition hover:bg-[#254936]"
                    >
                        Cari
                    </button>

                </form>
            </div>

            {{-- GAMBAR HERO --}}
            <div class="relative flex h-64 items-center justify-center md:h-80 lg:h-96">

                <div class="absolute inset-5 rounded-[45%_45%_10%_10%] bg-[#E8F1E8]"></div>

                <img
                    src="{{ asset('images/home/home-hero-pets.png') }}"
                    alt="Anjing dan kucing PetRescue"
                    class="relative z-10 h-full w-full object-contain object-bottom"
                >

            </div>

        </div>
    </section>


    {{-- PETA DAN LAPORAN --}}
    <section class="mx-auto max-w-7xl px-6 py-8">

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-5">

            {{-- BAGIAN PETA --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 shadow-sm lg:col-span-3">

                {{-- FILTER STATUS --}}
                <div class="flex flex-wrap items-center gap-2 border-b border-gray-100 bg-white p-4">

                    <span class="mr-2 text-sm font-bold text-[#252A26]">
                        Filter:
                    </span>

                    <a
                        href="{{ route('reports.map', request()->except(['status', 'page'])) }}"
                        class="rounded-full px-4 py-2 text-sm font-semibold transition
                        {{ !request('status') ? 'bg-[#315C46] text-white' : 'text-gray-600 hover:bg-gray-100' }}"
                    >
                        Semua
                    </a>

                    <a
                        href="{{ route('reports.map', array_merge(request()->except('page'), ['status' => 'perlu_penanganan'])) }}"
                        class="rounded-full px-3 py-2 text-sm transition
                        {{ request('status') === 'perlu_penanganan' ? 'bg-orange-100 font-semibold text-orange-700' : 'text-gray-600 hover:bg-gray-100' }}"
                    >
                        <span class="text-orange-500">●</span>
                        Perlu Penanganan
                    </a>

                    <a
                        href="{{ route('reports.map', array_merge(request()->except('page'), ['status' => 'dalam_proses'])) }}"
                        class="rounded-full px-3 py-2 text-sm transition
                        {{ request('status') === 'dalam_proses' ? 'bg-blue-100 font-semibold text-blue-700' : 'text-gray-600 hover:bg-gray-100' }}"
                    >
                        <span class="text-blue-500">●</span>
                        Dalam Proses
                    </a>

                    <a
                        href="{{ route('reports.map', array_merge(request()->except('page'), ['status' => 'tertangani'])) }}"
                        class="rounded-full px-3 py-2 text-sm transition
                        {{ request('status') === 'tertangani' ? 'bg-green-100 font-semibold text-green-700' : 'text-gray-600 hover:bg-gray-100' }}"
                    >
                        <span class="text-green-600">●</span>
                        Tertangani
                    </a>

                </div>

                {{-- PETA LEAFLET --}}
                <div id="report-map"></div>

                <div class="border-t border-gray-100 bg-white px-4 py-3">
                    <p class="text-xs text-gray-500">
                        <span class="font-semibold text-[#315C46]">●</span>
                        Lokasi laporan hewan terverifikasi.
                        Pilih marker untuk melihat informasi laporan.
                    </p>
                </div>

            </div>


            {{-- DAFTAR LAPORAN --}}
            <div class="overflow-hidden rounded-2xl border border-gray-200 shadow-sm lg:col-span-2">

                <div class="flex items-center justify-between border-b border-gray-100 p-5">

                    <div>
                        <h2 class="text-lg font-bold text-[#252A26]">
                            <span class="text-[#315C46]">⚑</span>
                            Laporan Terbaru
                        </h2>

                        <p class="mt-1 text-xs text-gray-500">
                            {{ $reports->total() }} laporan ditemukan
                        </p>
                    </div>

                </div>


                <div class="report-scroll max-h-[430px] space-y-4 overflow-y-auto p-4">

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

                        <a
                            href="{{ route('reports.show', $report->id) }}"
                            class="group flex items-center gap-3 border-b border-gray-100 pb-4 last:border-0"
                        >

                            @if ($report->primaryPhoto)
                                <img
                                    src="{{ asset('storage/' . $report->primaryPhoto->photo_path) }}"
                                    alt="{{ $report->title }}"
                                    class="h-16 w-16 shrink-0 rounded-xl object-cover"
                                >
                            @else
                                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-xl bg-[#E8F1E8] text-2xl">
                                    🐾
                                </div>
                            @endif

                            <div class="min-w-0 flex-1">

                                <h3 class="line-clamp-2 text-sm font-bold text-[#252A26] transition group-hover:text-[#315C46]">
                                    {{ $report->title }}
                                </h3>

                                <p class="mt-1 truncate text-xs text-gray-500">
                                    {{ $report->location_name }}, {{ $report->city }}
                                </p>

                                <span class="mt-2 inline-block rounded-full px-3 py-1 text-[10px] font-semibold {{ $statusInfo['class'] }}">
                                    {{ $statusInfo['label'] }}
                                </span>

                            </div>

                            <span class="text-xl text-gray-400 transition group-hover:translate-x-1 group-hover:text-[#315C46]">
                                ›
                            </span>

                        </a>

                    @empty

                        <div class="py-12 text-center">

                            <div class="mb-3 text-4xl">🐾</div>

                            <h3 class="font-bold text-[#252A26]">
                                Belum ada laporan
                            </h3>

                            <p class="mt-2 text-sm text-gray-500">
                                Belum ada laporan terverifikasi yang sesuai dengan pencarian atau filter ini.
                            </p>

                        </div>

                    @endforelse

                </div>

                {{-- PAGINATION --}}
                @if ($reports->hasPages())
                    <div class="border-t border-gray-100 p-4">
                        {{ $reports->links() }}
                    </div>
                @endif

            </div>

        </div>

    </section>


    {{-- CTA --}}
    <section class="mx-auto max-w-7xl px-6 py-10">

        <div class="relative flex flex-col items-center justify-between gap-6 overflow-hidden rounded-2xl bg-[#315C46] px-7 py-8 md:flex-row md:px-10">

            <div class="flex items-center gap-5 text-white">

                <div class="text-5xl">🐾</div>

                <div>
                    <h2 class="text-xl font-bold md:text-2xl">
                        Laporkan Hewan di Sekitarmu!
                    </h2>

                    <p class="mt-1 text-sm text-white/80">
                        Bantu kami menyelamatkan lebih banyak hewan bersama.
                    </p>
                </div>

            </div>

            <a
                href="{{ route('login') }}"
                class="shrink-0 rounded-full bg-white px-7 py-3 text-sm font-semibold text-[#252A26] transition hover:bg-gray-100"
            >
                Laporkan Sekarang →
            </a>

        </div>

    </section>

</main>


{{-- LEAFLET JAVASCRIPT --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const mapElement = document.getElementById('report-map');

    if (!mapElement) {
        return;
    }

    // Data marker dari database Laravel
    const reports = @json($mapReports);

    // Titik awal peta Indonesia
    const defaultCenter = [-2.5489, 118.0149];

    const map = L.map('report-map').setView(defaultCenter, 5);

    // Tile OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const statusColors = {
        perlu_penanganan: '#E99A25',
        dalam_proses: '#3989C9',
        tertangani: '#315C46'
    };

    const markers = [];

    reports.forEach(function (report) {

        const markerColor = statusColors[report.status] || '#315C46';

        const marker = L.circleMarker(
            [report.latitude, report.longitude],
            {
                radius: 9,
                fillColor: markerColor,
                color: '#ffffff',
                weight: 3,
                opacity: 1,
                fillOpacity: 1
            }
        ).addTo(map);

        // Membuat popup dengan teks aman
        const popupContent = document.createElement('div');

        const title = document.createElement('strong');
        title.textContent = report.title;

        const location = document.createElement('p');
        location.textContent = report.location + ', ' + report.city;
        location.style.margin = '6px 0';

        const detailLink = document.createElement('a');
        detailLink.href = report.detail_url;
        detailLink.textContent = 'Lihat Detail Laporan';
        detailLink.style.color = '#315C46';
        detailLink.style.fontWeight = 'bold';

        popupContent.appendChild(title);
        popupContent.appendChild(location);
        popupContent.appendChild(detailLink);

        marker.bindPopup(popupContent);

        markers.push(marker);

    });

    // Sesuaikan tampilan dengan lokasi laporan
    if (markers.length > 0) {

        const markerGroup = L.featureGroup(markers);

        map.fitBounds(markerGroup.getBounds(), {
            padding: [35, 35],
            maxZoom: 13
        });

    }

});
</script>

@endsection
