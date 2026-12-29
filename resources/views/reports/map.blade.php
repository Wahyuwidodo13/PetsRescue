
@extends('layouts.app')

@section('title', 'Peta Laporan Hewan - PetRescue')

@section('content')

<style>
    .map-canvas {
        background-color: #eaf1ec;
        background-image:
            linear-gradient(35deg, transparent 47%, #ffffff 48%, #ffffff 50%, transparent 51%),
            linear-gradient(125deg, transparent 46%, #ffffff 47%, #ffffff 49%, transparent 50%),
            linear-gradient(90deg, transparent 48%, #d3e4dc 49%, #d3e4dc 51%, transparent 52%);
        background-size: 180px 150px, 220px 180px, 250px 200px;
        position: relative;
        overflow: hidden;
    }

    .map-marker {
        position: absolute;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50% 50% 50% 0;
        transform: rotate(-45deg);
        background: #315c46;
        color: white;
        box-shadow: 0 3px 8px #00000025;
    }

    .map-marker span {
        transform: rotate(45deg);
        font-size: 15px;
    }

    .map-marker.warning {
        background: #e99a25;
    }

    .map-marker.process {
        background: #3989c9;
    }

    .report-scroll::-webkit-scrollbar {
        width: 5px;
    }

    .report-scroll::-webkit-scrollbar-thumb {
        background: #cbd5ce;
        border-radius: 10px;
    }
</style>

<main class="bg-white">

    {{-- HERO --}}
    <section class="relative overflow-hidden border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-6 py-10 lg:py-12 grid grid-cols-1 lg:grid-cols-2 items-center gap-8">

            <div class="relative z-10">
                <div class="flex items-center gap-2 text-sm text-gray-500 mb-5">
                    <a href="{{ url('/beranda') }}" class="hover:text-[#315C46]">
                        Beranda
                    </a>
                    <span>›</span>
                    <span class="text-[#315C46] font-medium">Peta Laporan</span>
                </div>

                <h1 class="text-3xl md:text-5xl font-extrabold leading-tight text-[#252A26]">
                    Peta Laporan Hewan
                </h1>

                <p class="mt-4 text-gray-600 text-base md:text-lg max-w-lg">
                    Temukan lokasi laporan hewan yang telah terverifikasi
                    di sekitar Anda.
                </p>

                <form action="{{ url('/peta-laporan') }}" method="GET"
                    class="mt-6 flex max-w-xl bg-white border border-gray-200 rounded-full overflow-hidden shadow-sm">

                    <div class="flex items-center pl-5 text-[#315C46]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>

                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari lokasi, kota, atau nama hewan..."
                        class="w-full px-3 py-3 outline-none text-sm text-gray-700"
                    >

                    <button type="submit"
                        class="bg-[#315C46] hover:bg-[#254936] text-white px-6 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7" stroke-width="2" />
                            <path stroke-linecap="round" stroke-width="2"
                                d="m16 16 4 4" />
                        </svg>
                    </button>
                </form>
            </div>

            {{-- GAMBAR HERO --}}
            <div class="relative h-64 md:h-80 lg:h-96 flex items-center justify-center">
                <div class="absolute inset-5 bg-[#E8F1E8] rounded-[45%_45%_10%_10%]"></div>

                <img
                    src="{{ asset('images/home/home-hero-pets.png') }}"
                    alt="Anjing dan kucing PetRescue"
                    class="relative z-10 w-full h-full object-contain object-bottom"
                >
            </div>

        </div>
    </section>


    {{-- PETA DAN LAPORAN TERBARU --}}
    <section class="max-w-7xl mx-auto px-6 py-8">

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-5">

            {{-- BAGIAN PETA --}}
            <div class="lg:col-span-3 border border-gray-200 rounded-2xl overflow-hidden shadow-sm">

                {{-- FILTER STATUS --}}
                <div class="flex flex-wrap items-center gap-3 p-4 border-b border-gray-100 bg-white">

                    <button class="px-4 py-2 rounded-full bg-[#315C46] text-white text-sm font-semibold">
                        Semua
                    </button>

                    <button class="px-3 py-2 rounded-full text-sm text-gray-600 hover:bg-gray-100">
                        <span class="text-orange-500">●</span>
                        Perlu Penanganan
                    </button>

                    <button class="px-3 py-2 rounded-full text-sm text-gray-600 hover:bg-gray-100">
                        <span class="text-blue-500">●</span>
                        Dalam Proses
                    </button>

                    <button class="px-3 py-2 rounded-full text-sm text-gray-600 hover:bg-gray-100">
                        <span class="text-green-600">●</span>
                        Tertangani
                    </button>

                </div>

                {{-- AREA PETA SIMULASI --}}
                <div class="map-canvas h-[350px] md:h-[430px]">

                    {{-- Area hijau dekoratif --}}
                    <div class="absolute top-12 left-16 w-28 h-16 bg-[#c5dfce] rounded-full rotate-[-25deg]"></div>
                    <div class="absolute bottom-16 left-1/3 w-24 h-12 bg-[#c5dfce] rounded-full rotate-[20deg]"></div>
                    <div class="absolute top-20 right-16 w-28 h-20 bg-[#c5dfce] rounded-full rotate-[-15deg]"></div>

                    {{-- Penanda lokasi --}}
                    <div class="map-marker top-[20%] left-[20%]">
                        <span>✓</span>
                    </div>

                    <div class="map-marker warning top-[18%] left-[48%]">
                        <span>!</span>
                    </div>

                    <div class="map-marker top-[24%] right-[20%]">
                        <span>✓</span>
                    </div>

                    <div class="map-marker top-[52%] left-[12%]">
                        <span>✓</span>
                    </div>

                    <div class="map-marker top-[58%] left-[55%]">
                        <span>✓</span>
                    </div>

                    <div class="map-marker process top-[65%] right-[15%]">
                        <span>↻</span>
                    </div>

                    <div class="map-marker warning bottom-[12%] left-[35%]">
                        <span>!</span>
                    </div>

                    {{-- Kartu informasi lokasi --}}
                    <div class="absolute top-[42%] left-[35%] bg-white rounded-xl shadow-lg p-3 flex items-center gap-3 max-w-[210px]">
                        <img
                            src="{{ asset('images/reports/report-cat-mini.jpg') }}"
                            class="w-12 h-12 rounded-lg object-cover"
                            alt="Kucing terlantar"
                        >

                        <div class="min-w-0">
                            <p class="text-xs font-bold text-[#252A26]">
                                Kucing terlantar
                            </p>
                            <p class="text-[10px] text-gray-500">
                                Yogyakarta · 2 jam lalu
                            </p>
                            <span class="text-[10px] text-[#315C46] font-semibold">
                                Terverifikasi
                            </span>
                        </div>
                    </div>

                    {{-- Kontrol zoom dekoratif --}}
                    <div class="absolute bottom-4 left-4 flex flex-col gap-1">
                        <button class="w-9 h-9 bg-white rounded-lg shadow text-xl">+</button>
                        <button class="w-9 h-9 bg-white rounded-lg shadow text-xl">−</button>
                    </div>

                    <button class="absolute top-4 right-4 w-10 h-10 bg-white rounded-lg shadow flex items-center justify-center">
                        <svg class="w-5 h-5 text-[#315C46]" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="3" stroke-width="2" />
                            <path stroke-linecap="round" stroke-width="2"
                                d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06-1.7 1.7-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.5V20h-2.4v-.09a1.65 1.65 0 00-1-1.5 1.65 1.65 0 00-1.82.33l-.06.06-1.7-1.7.06-.06A1.65 1.65 0 008.6 15a1.65 1.65 0 00-1.5-1H7v-2.4h.1a1.65 1.65 0 001.5-1 1.65 1.65 0 00-.33-1.82l-.06-.06 1.7-1.7.06.06a1.65 1.65 0 001.82.33 1.65 1.65 0 001-1.5V5h2.4v.1a1.65 1.65 0 001 1.5 1.65 1.65 0 001.82-.33l.06-.06 1.7 1.7-.06.06A1.65 1.65 0 0019.4 10c.4.6.9 1 1.5 1h.1v2.4h-.1a1.65 1.65 0 00-1.5 1.6z" />
                        </svg>
                    </button>

                </div>
            </div>


            {{-- DAFTAR LAPORAN TERBARU --}}
            <div class="lg:col-span-2 border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

                <div class="flex items-center justify-between p-5 border-b border-gray-100">
                    <h2 class="font-bold text-lg text-[#252A26]">
                        <span class="text-[#315C46]">⚑</span>
                        Laporan Terbaru
                    </h2>

                    <a href="{{ url('/laporan') }}"
                        class="text-xs font-semibold text-[#315C46] hover:underline">
                        Lihat Semua →
                    </a>
                </div>

                <div class="p-4 space-y-4 report-scroll max-h-[430px] overflow-y-auto">

                    {{-- LAPORAN 1 --}}
                    <a href="#detail-laporan"
                        class="flex items-center gap-3 pb-4 border-b border-gray-100 group">

                        <img
                            src="{{ asset('images/reports/report-cat-mini.jpg') }}"
                            alt="Kucing terlantar"
                            class="w-16 h-16 rounded-xl object-cover"
                        >

                        <div class="flex-1 min-w-0">
                            <h3 class="text-sm font-bold group-hover:text-[#315C46]">
                                Kucing terlantar di Jalan Malioboro
                            </h3>
                            <p class="text-xs text-gray-500 mt-1">
                                Yogyakarta · 2 jam lalu
                            </p>
                            <span class="inline-block mt-2 px-3 py-1 rounded-full bg-[#E5F0E8] text-[#315C46] text-[10px] font-semibold">
                                Terverifikasi
                            </span>
                        </div>

                        <span class="text-gray-500 text-xl">›</span>
                    </a>

                    {{-- LAPORAN 2 --}}
                    <a href="#detail-laporan"
                        class="flex items-center gap-3 pb-4 border-b border-gray-100 group">

                        <img
                            src="{{ asset('images/reports/report-dog.jpg') }}"
                            alt="Anjing sakit"
                            class="w-16 h-16 rounded-xl object-cover"
                        >

                        <div class="flex-1 min-w-0">
                            <h3 class="text-sm font-bold group-hover:text-[#315C46]">
                                Anjing sakit di Condongcatur
                            </h3>
                            <p class="text-xs text-gray-500 mt-1">
                                Sleman · 3 jam lalu
                            </p>
                            <span class="inline-block mt-2 px-3 py-1 rounded-full bg-orange-100 text-orange-700 text-[10px] font-semibold">
                                Dalam Proses
                            </span>
                        </div>

                        <span class="text-gray-500 text-xl">›</span>
                    </a>

                    {{-- LAPORAN 3 --}}
                    <a href="#detail-laporan"
                        class="flex items-center gap-3 pb-4 border-b border-gray-100 group">

                        <img
                            src="{{ asset('images/reports/report-kitten.jpg') }}"
                            alt="Anak kucing"
                            class="w-16 h-16 rounded-xl object-cover"
                        >

                        <div class="flex-1 min-w-0">
                            <h3 class="text-sm font-bold group-hover:text-[#315C46]">
                                Anak kucing di area kampus
                            </h3>
                            <p class="text-xs text-gray-500 mt-1">
                                Yogyakarta · 5 jam lalu
                            </p>
                            <span class="inline-block mt-2 px-3 py-1 rounded-full bg-[#E5F0E8] text-[#315C46] text-[10px] font-semibold">
                                Terverifikasi
                            </span>
                        </div>

                        <span class="text-gray-500 text-xl">›</span>
                    </a>

                    {{-- LAPORAN 4 --}}
                    <a href="#detail-laporan"
                        class="flex items-center gap-3 group">

                        <img
                            src="{{ asset('images/reports/report-dog.jpg') }}"
                            alt="Anjing terlantar"
                            class="w-16 h-16 rounded-xl object-cover"
                        >

                        <div class="flex-1 min-w-0">
                            <h3 class="text-sm font-bold group-hover:text-[#315C46]">
                                Anjing terlantar di Ringroad
                            </h3>
                            <p class="text-xs text-gray-500 mt-1">
                                Sleman · 6 jam lalu
                            </p>
                            <span class="inline-block mt-2 px-3 py-1 rounded-full bg-orange-100 text-orange-700 text-[10px] font-semibold">
                                Perlu Tindakan
                            </span>
                        </div>

                        <span class="text-gray-500 text-xl">›</span>
                    </a>

                </div>
            </div>

        </div>
    </section>


    {{-- DETAIL LAPORAN --}}
    <section id="detail-laporan" class="max-w-7xl mx-auto px-6 py-4">

        <div class="border border-gray-200 rounded-2xl p-5 md:p-6 shadow-sm">

            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <h2 class="text-xl font-bold text-[#252A26]">
                    <span class="text-[#315C46]">●</span>
                    Detail Laporan
                </h2>

                <a href="#"
                    class="border border-gray-300 rounded-full px-4 py-2 text-sm hover:bg-gray-50">
                    ← Kembali ke Peta
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-5 gap-6">

                <div class="md:col-span-2">
                    <img
                        src="{{ asset('images/reports/report-cat-mini.jpg') }}"
                        alt="Kucing terlantar di Jalan Malioboro"
                        class="w-full h-64 md:h-full min-h-[230px] object-cover rounded-xl"
                    >
                </div>

                <div class="md:col-span-3">

                    <h3 class="text-xl font-bold text-[#252A26]">
                        Kucing terlantar di Jalan Malioboro
                    </h3>

                    <div class="flex flex-wrap items-center gap-4 mt-3 text-sm text-gray-500">
                        <span>📍 Yogyakarta</span>
                        <span>◷ 2 jam lalu</span>
                        <span class="bg-[#E5F0E8] text-[#315C46] px-3 py-1 rounded-full font-semibold">
                            ✓ Terverifikasi
                        </span>
                    </div>

                    <p class="text-gray-600 text-sm leading-relaxed mt-4">
                        Kucing terlihat sendirian di trotoar Jalan Malioboro,
                        dalam kondisi sehat namun tampak lapar. Mohon segera
                        ditindaklanjuti.
                    </p>

                    <div class="border-t border-gray-100 mt-5 pt-5">

                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">

                            <div class="flex-1">
                                <h4 class="font-bold text-[#252A26] mb-3">
                                    <span class="text-[#315C46]">●</span>
                                    Informasi Tambahan
                                </h4>

                                <div class="grid grid-cols-[110px_10px_1fr] gap-y-2 text-sm text-gray-600">
                                    <span>Jenis Hewan</span>
                                    <span>:</span>
                                    <span>Kucing</span>

                                    <span>Warna</span>
                                    <span>:</span>
                                    <span>Abu-abu Putih</span>

                                    <span>Kondisi</span>
                                    <span>:</span>
                                    <span>Sehat, Lapar</span>
                                </div>
                            </div>

                            <a href="#"
                                class="inline-flex justify-center items-center gap-2 bg-[#315C46] hover:bg-[#254936] text-white px-6 py-3 rounded-full text-sm font-semibold transition">
                                Lihat Lokasi di Maps →
                            </a>

                        </div>
                    </div>

                </div>
            </div>
        </div>

    </section>


    {{-- CTA --}}
    <section class="max-w-7xl mx-auto px-6 py-10">
        <div class="relative overflow-hidden rounded-2xl bg-[#315C46] px-7 py-8 md:px-10 flex flex-col md:flex-row items-center justify-between gap-6">

            <div class="flex items-center gap-5 text-white">
                <div class="text-5xl">🐾</div>

                <div>
                    <h2 class="text-xl md:text-2xl font-bold">
                        Laporkan Hewan di Sekitarmu!
                    </h2>

                    <p class="text-sm text-white/80 mt-1">
                        Bantu kami menyelamatkan lebih banyak hewan bersama.
                    </p>
                </div>
            </div>

            <a href="{{ url('/login') }}"
                class="shrink-0 bg-white text-[#252A26] hover:bg-gray-100 px-7 py-3 rounded-full font-semibold text-sm transition">
                Laporkan Sekarang →
            </a>

        </div>
    </section>

</main>

@endsection
