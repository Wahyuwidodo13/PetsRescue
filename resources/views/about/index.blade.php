
@extends('layouts.app')

@section('title', 'Tentang Kami - PetRescue')

@section('content')

<main class="bg-white text-[#252A26]">

    {{-- HERO TENTANG KAMI --}}
    <section class="relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6">

            <div class="grid grid-cols-1 lg:grid-cols-2 items-center min-h-[360px]">

                {{-- KONTEN HERO --}}
                <div class="relative z-10 py-10 lg:py-14">

                    <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
                        <a href="{{ route('home') }}"
                            class="flex items-center gap-2 hover:text-[#315C46]">
                            <svg class="w-4 h-4 text-[#315C46]" fill="currentColor"
                                viewBox="0 0 24 24">
                                <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                            </svg>
                            Beranda
                        </a>
                        <span>›</span>
                        <span class="text-[#315C46] font-medium">Tentang Kami</span>
                    </div>

                    <h1 class="text-5xl md:text-6xl font-extrabold leading-[1.05] tracking-tight">
                        Tentang
                        <span class="block text-[#315C46]">PetRescue</span>
                    </h1>

                    <p class="mt-5 max-w-lg text-base md:text-lg text-gray-700 leading-relaxed">
                        Bersama untuk menyelamatkan hewan, mewujudkan dunia
                        yang lebih peduli dan ramah terhadap semua makhluk hidup.
                    </p>

                    <a href="#keunggulan"
                        class="inline-flex items-center gap-3 mt-6 px-6 py-3 rounded-full bg-[#315C46] text-white font-semibold text-sm hover:bg-[#254936] transition">
                        <span class="text-lg">→</span>
                        Jelajahi Lebih Lanjut
                    </a>
                </div>

                {{-- GAMBAR HERO --}}
                <div class="relative h-[280px] md:h-[350px] lg:h-[360px]">

                    <img
                        src="{{ asset('images/home/home-hero-pets.png') }}"
                        alt="Anjing dan kucing PetRescue"
                        class="absolute inset-0 w-full h-full object-contain object-bottom"
                    >

                    <span class="absolute top-8 right-10 text-5xl text-[#315C46]">♡</span>
                    <span class="absolute top-8 left-10 text-3xl text-[#315C46]">〃</span>
                </div>

            </div>
        </div>
    </section>


    {{-- VISI DAN MISI --}}
    <section class="max-w-7xl mx-auto px-6 py-6">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- VISI --}}
            <div class="flex items-center gap-5 border border-gray-200 rounded-2xl p-5 md:p-6 shadow-sm">

                <div class="w-20 h-20 shrink-0 rounded-full bg-[#E8F1E8] flex items-center justify-center">
                    <svg class="w-11 h-11 text-[#315C46]" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2.5" stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                        <circle cx="12" cy="12" r="3" stroke-width="2.5"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-xl font-bold mb-2">Visi Kami</h2>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Menjadi platform terdepan dalam penyelamatan hewan
                        di Indonesia, dengan teknologi yang mendukung
                        kepedulian dan aksi nyata.
                    </p>
                </div>
            </div>

            {{-- MISI --}}
            <div class="flex items-center gap-5 border border-gray-200 rounded-2xl p-5 md:p-6 shadow-sm">

                <div class="w-20 h-20 shrink-0 rounded-full bg-[#E8F1E8] flex items-center justify-center">
                    <svg class="w-12 h-12 text-[#315C46]" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9" stroke-width="2.5"/>
                        <circle cx="12" cy="12" r="5" stroke-width="2.5"/>
                        <circle cx="12" cy="12" r="1.5" fill="currentColor"/>
                        <path stroke-width="2.5" stroke-linecap="round"
                            d="m14 10 7-7m-4 0h4v4"/>
                    </svg>
                </div>

                <div>
                    <h2 class="text-xl font-bold mb-2">Misi Kami</h2>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Menghubungkan pelapor, relawan, dan penampungan
                        untuk menyelamatkan hewan secara cepat, tepat,
                        dan berkelanjutan.
                    </p>
                </div>
            </div>

        </div>
    </section>


    {{-- MENGAPA MEMILIH PETRESCUE --}}
    <section class="max-w-7xl mx-auto px-6 py-5">

        <div class="bg-[#E8F1E8] rounded-2xl p-6 md:p-7">

            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 items-center">

                <div class="lg:col-span-2">
                    <h2 class="text-2xl md:text-3xl font-extrabold leading-tight">
                        Mengapa Memilih
                        <span class="block">PetRescue?</span>
                    </h2>

                    <p class="mt-2 text-gray-700">
                        Karena setiap hewan berhak mendapatkan
                        kesempatan kedua.
                    </p>
                </div>

                <div class="lg:col-span-3 grid grid-cols-2 md:grid-cols-4">

                    {{-- ITEM 1 --}}
                    <div class="flex flex-col items-center text-center px-3 py-3 border-l border-[#315C46]/20">
                        <svg class="w-10 h-10 text-[#315C46] mb-3"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2 3 6v6c0 5.5 3.8 9.8 9 11 5.2-1.2 9-5.5 9-11V6l-9-4zm-1 15-4-4 1.4-1.4L11 14.2l5.6-5.6L18 10l-7 7z"/>
                        </svg>
                        <p class="text-sm font-medium leading-tight">
                            Verifikasi Laporan Dengan AI
                        </p>
                    </div>

                    {{-- ITEM 2 --}}
                    <div class="flex flex-col items-center text-center px-3 py-3 border-l border-[#315C46]/20">
                        <svg class="w-10 h-10 text-[#315C46] mb-3"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C8.1 2 5 5.1 5 9c0 5.3 7 13 7 13s7-7.7 7-13c0-3.9-3.1-7-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/>
                        </svg>
                        <p class="text-sm font-medium leading-tight">
                            Pelacakan Lokasi Real-Time
                        </p>
                    </div>

                    {{-- ITEM 3 --}}
                    <div class="flex flex-col items-center text-center px-3 py-3 border-l border-[#315C46]/20">
                        <svg class="w-10 h-10 text-[#315C46] mb-3"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path d="M16 11a4 4 0 1 0-4-4 4 4 0 0 0 4 4zM8 11a3.5 3.5 0 1 0-3.5-3.5A3.5 3.5 0 0 0 8 11zm8 2c-2.7 0-8 1.4-8 4v3h16v-3c0-2.6-5.3-4-8-4zM8 13c-2.3 0-7 1.2-7 3.5V20h5v-3c0-1.5.8-2.7 2.1-3.5z"/>
                        </svg>
                        <p class="text-sm font-medium leading-tight">
                            Kolaborasi Komunitas
                        </p>
                    </div>

                    {{-- ITEM 4 --}}
                    <div class="flex flex-col items-center text-center px-3 py-3 border-l border-[#315C46]/20">
                        <svg class="w-10 h-10 text-[#315C46] mb-3"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 21.4 10.6 20C5.4 15.3 2 12.2 2 8.5A5.5 5.5 0 0 1 7.5 3c1.7 0 3.3.8 4.5 2.1A6 6 0 0 1 16.5 3 5.5 5.5 0 0 1 22 8.5c0 3.7-3.4 6.8-8.6 11.5z"/>
                        </svg>
                        <p class="text-sm font-medium leading-tight">
                            Peduli Tanpa Batas
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </section>


    {{-- KEUNGGULAN --}}
    <section id="keunggulan" class="max-w-7xl mx-auto px-6 py-7">

        <div class="mb-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-[#E8F1E8] flex items-center justify-center text-[#315C46] text-2xl">
                    🐾
                </div>

                <h2 class="text-2xl font-extrabold">
                    Keunggulan Kami
                </h2>
            </div>

            <p class="text-sm text-gray-600 ml-[52px] mt-1">
                Fitur unggulan yang membuat PetRescue berbeda.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

            {{-- KEUNGGULAN 1 --}}
            <div class="border border-gray-200 rounded-2xl p-5 text-center hover:shadow-md transition">
                <svg class="w-11 h-11 mx-auto mb-3 text-[#315C46]"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-width="2.2" stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3 6 9 3l6 3 6-3v15l-6 3-6-3-6 3V6z"/>
                    <path stroke-width="2.2" stroke-linecap="round"
                        d="M9 3v15m6-12v15"/>
                    <circle cx="15" cy="10" r="1.5" fill="currentColor"/>
                </svg>

                <h3 class="font-bold">Peta Laporan Interaktif</h3>
                <p class="text-sm text-gray-600 mt-2">
                    Lihat sebaran laporan hewan di sekitar Anda.
                </p>
            </div>

            {{-- KEUNGGULAN 2 --}}
            <div class="border border-gray-200 rounded-2xl p-5 text-center hover:shadow-md transition">
                <svg class="w-11 h-11 mx-auto mb-3 text-[#315C46]"
                    fill="currentColor" viewBox="0 0 24 24">
                    <path d="M13 2 4 14h6l-1 8 11-14h-7l2-6z"/>
                </svg>

                <h3 class="font-bold">Proses Cepat</h3>
                <p class="text-sm text-gray-600 mt-2">
                    Laporkan dan dapatkan respons dalam waktu singkat.
                </p>
            </div>

            {{-- KEUNGGULAN 3 --}}
            <div class="border border-gray-200 rounded-2xl p-5 text-center hover:shadow-md transition">
                <svg class="w-11 h-11 mx-auto mb-3 text-[#315C46]"
                    fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2 3 6v6c0 5.5 3.8 9.8 9 11 5.2-1.2 9-5.5 9-11V6l-9-4zm-1 15-4-4 1.4-1.4L11 14.2l5.6-5.6L18 10l-7 7z"/>
                </svg>

                <h3 class="font-bold">Keamanan Data</h3>
                <p class="text-sm text-gray-600 mt-2">
                    Data Anda aman dan terlindungi.
                </p>
            </div>

            {{-- KEUNGGULAN 4 --}}
            <div class="border border-gray-200 rounded-2xl p-5 text-center hover:shadow-md transition">
                <svg class="w-11 h-11 mx-auto mb-3 text-[#315C46]"
                    fill="currentColor" viewBox="0 0 24 24">
                    <path d="M16 11a4 4 0 1 0-4-4 4 4 0 0 0 4 4zM8 11a3.5 3.5 0 1 0-3.5-3.5A3.5 3.5 0 0 0 8 11zm8 2c-2.7 0-8 1.4-8 4v3h16v-3c0-2.6-5.3-4-8-4zM8 13c-2.3 0-7 1.2-7 3.5V20h5v-3c0-1.5.8-2.7 2.1-3.5z"/>
                </svg>

                <h3 class="font-bold">Komunitas Peduli</h3>
                <p class="text-sm text-gray-600 mt-2">
                    Bersama relawan dan penampungan terpercaya.
                </p>
            </div>

        </div>
    </section>


    {{-- TIM PETRESCUE --}}
    <section class="max-w-7xl mx-auto px-6 py-7">

        <div class="mb-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-[#E8F1E8] flex items-center justify-center text-[#315C46] text-xl">
                    <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M16 11a4 4 0 1 0-4-4 4 4 0 0 0 4 4zM8 11a3.5 3.5 0 1 0-3.5-3.5A3.5 3.5 0 0 0 8 11zm8 2c-2.7 0-8 1.4-8 4v3h16v-3c0-2.6-5.3-4-8-4zM8 13c-2.3 0-7 1.2-7 3.5V20h5v-3c0-1.5.8-2.7 2.1-3.5z"/>
                    </svg>
                </div>

                <h2 class="text-2xl font-extrabold">
                    Tim di Balik PetRescue
                </h2>
            </div>

            <p class="text-sm text-gray-600 ml-[52px] mt-1">
                Kami adalah sekelompok individu yang peduli terhadap
                kesejahteraan hewan dan lingkungan.
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">

            {{-- ANGGOTA 1 --}}
            <div class="text-center">
                <div class="w-28 h-28 md:w-32 md:h-32 mx-auto rounded-full bg-[#E8F1E8] overflow-hidden flex items-center justify-center">
                    <span class="text-3xl font-bold text-[#315C46]">AP</span>
                </div>
                <h3 class="font-bold mt-3">Pandu Asmoro</h3>
                <p class="text-sm text-gray-500">Project Manager</p>
            </div>

            {{-- ANGGOTA 2 --}}
            <div class="text-center">
                <div class="w-28 h-28 md:w-32 md:h-32 mx-auto rounded-full bg-[#E8F1E8] overflow-hidden flex items-center justify-center">
                    <span class="text-3xl font-bold text-[#315C46]">SN</span>
                </div>
                <h3 class="font-bold mt-3">Pradipta Ady</h3>
                <p class="text-sm text-gray-500">UI/UX Designer</p>
            </div>

            {{-- ANGGOTA 3 --}}
            <div class="text-center">
                <div class="w-28 h-28 md:w-32 md:h-32 mx-auto rounded-full bg-[#E8F1E8] overflow-hidden flex items-center justify-center">
                    <span class="text-3xl font-bold text-[#315C46]">BS</span>
                </div>
                <h3 class="font-bold mt-3">Tia</h3>
                <p class="text-sm text-gray-500">Developer</p>
            </div>

            {{-- ANGGOTA 4 --}}
            <div class="text-center">
                <div class="w-28 h-28 md:w-32 md:h-32 mx-auto rounded-full bg-[#E8F1E8] overflow-hidden flex items-center justify-center">
                    <span class="text-3xl font-bold text-[#315C46]">DL</span>
                </div>
                <h3 class="font-bold mt-3">Wahyu Widodo</h3>
                <p class="text-sm text-gray-500">Content Writer</p>
            </div>

        </div>
    </section>


    {{-- CTA --}}
    <section class="max-w-7xl mx-auto px-6 py-7">

        <div class="relative overflow-hidden bg-[#315C46] rounded-2xl px-6 py-7 md:px-8 flex flex-col md:flex-row items-center justify-between gap-5">

            <div class="flex items-center gap-4 text-white">
                <div class="text-5xl">🐾</div>

                <div>
                    <h2 class="text-xl md:text-2xl font-extrabold">
                        Mari Bergabung Bersama PetRescue!
                    </h2>
                    <p class="text-sm text-white/85 mt-1">
                        Jadilah bagian dari gerakan penyelamatan hewan di Indonesia.
                    </p>
                </div>
            </div>

            <a href="{{ url('/login') }}"
                class="shrink-0 inline-flex items-center gap-3 bg-white text-[#252A26] px-6 py-3 rounded-full font-bold text-sm hover:bg-gray-100 transition">
                Laporkan Hewan Sekarang
                <span>→</span>
            </a>

            <div class="absolute -right-5 -bottom-10 text-white/10 text-8xl pointer-events-none">
                🐾
            </div>

        </div>
    </section>

</main>

@endsection
