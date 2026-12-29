@extends('layouts.app')

@section('title', 'Beranda — PetRescue')

@section('content')

<main class="w-full overflow-hidden">

    {{-- ================= HERO ================= --}}
    <section class="mx-auto grid max-w-[1440px] items-center gap-8 px-6 py-10 md:grid-cols-2 lg:px-12 lg:py-8">

        {{-- Konten Hero --}}
        <div class="relative z-10">
            <h1 class="max-w-[580px] text-4xl font-extrabold leading-[1.15] tracking-tight text-[#252A26] md:text-5xl lg:text-[54px]">
                Bersama, kita
                <span class="text-[#315C46]">selamatkan</span>
                hewan yang membutuhkan!
            </h1>

            <p class="mt-5 max-w-[490px] text-base leading-relaxed text-[#252A26]/80 md:text-lg">
                PetRescue hadir untuk membantu menemukan,
                menyelamatkan, dan merawat hewan terlantar
                di seluruh Indonesia.
            </p>

            <div class="mt-7 flex flex-wrap gap-3">
                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-3 rounded-full bg-[#315C46] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#252A26]">
                    <span aria-hidden="true">＋</span>
                    Laporkan Hewan
                    <span aria-hidden="true">→</span>
                </a>

                <a href="#cara-kerja"
                   class="inline-flex items-center gap-3 rounded-full border border-[#252A26]/50 px-6 py-3 text-sm font-semibold text-[#252A26] transition hover:bg-[#315C46] hover:text-white">
                    Pelajari Lebih Lanjut
                    <span aria-hidden="true">↓</span>
                </a>
            </div>
        </div>

        {{-- Gambar Hero: tanpa border, card, atau bingkai --}}
        <div class="relative flex min-h-[300px] items-end justify-center md:min-h-[370px] lg:min-h-[390px]">
            <img
                src="{{ asset('images/home/home-hero-pets.png') }}"
                alt="Anjing dan kucing yang menjadi bagian dari PetRescue"
                class="h-[320px] w-full object-contain object-bottom md:h-[390px] lg:h-[420px]"
            >
        </div>

    </section>


    {{-- ================= STATISTIK ================= --}}
    <section class="mx-auto max-w-[1440px] px-6 lg:px-12">
        <div class="grid grid-cols-2 gap-y-6 rounded-2xl bg-[#F1F4F0] px-5 py-6 md:grid-cols-4 md:gap-2">

            @php
                $statistics = [
                    ['icon' => '🐾', 'number' => '12.500+', 'label' => 'Hewan Terselamatkan'],
                    ['icon' => '👥', 'number' => '8.200+', 'label' => 'Relawan Aktif'],
                    ['icon' => '🏠', 'number' => '750+', 'label' => 'Penampungan Terverifikasi'],
                    ['icon' => '✓', 'number' => '99%', 'label' => 'Laporan Terverifikasi'],
                ];
            @endphp

            @foreach ($statistics as $index => $stat)
                <div class="flex items-center justify-center gap-3 border-gray-300 px-2 md:border-r md:last:border-r-0">
                    <span class="text-3xl text-[#315C46]">
                        {{ $stat['icon'] }}
                    </span>

                    <div>
                        <h3 class="text-xl font-extrabold text-[#252A26]">
                            {{ $stat['number'] }}
                        </h3>
                        <p class="text-xs text-[#252A26]/75">
                            {{ $stat['label'] }}
                        </p>
                    </div>
                </div>
            @endforeach

        </div>
    </section>


    {{-- ================= PETA DAN LAPORAN TERBARU ================= --}}
    <section class="mx-auto grid max-w-[1440px] gap-5 px-6 py-8 lg:grid-cols-[1.45fr_1fr] lg:px-12">

        {{-- Peta Laporan --}}
        <div id="peta" class="overflow-hidden rounded-2xl border border-gray-200 bg-white">

            <div class="flex items-center justify-between px-5 py-4">
                <h2 class="flex items-center gap-2 text-lg font-extrabold">
                    <span class="text-[#315C46]">📍</span>
                    Peta Laporan Hewan
                </h2>

                <a href="{{ route('home') }}#peta"
                   class="text-xs font-semibold text-[#315C46] hover:underline">
                    Lihat Peta Lengkap →
                </a>
            </div>

            {{-- Tampilan peta sementara --}}
            <div class="relative flex h-[280px] items-center justify-center overflow-hidden bg-[#E8EEE9]">

                <div class="absolute inset-0 opacity-50"
                     style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 18px 18px;">
                </div>

                {{-- Bentuk visual peta sementara --}}
                <div class="absolute left-[10%] top-[20%] h-20 w-32 rotate-[-25deg] rounded-[50%] bg-[#B7D8C4]"></div>
                <div class="absolute left-[40%] top-[40%] h-14 w-32 rotate-[15deg] rounded-[50%] bg-[#B7D8C4]"></div>
                <div class="absolute right-[8%] top-[25%] h-24 w-20 rotate-[30deg] rounded-[50%] bg-[#B7D8C4]"></div>
                <div class="absolute bottom-[10%] left-[25%] h-10 w-24 rotate-[20deg] rounded-[50%] bg-[#B7D8C4]"></div>

                {{-- Penanda laporan --}}
                @foreach ([
                    ['top' => '25%', 'left' => '18%'],
                    ['top' => '55%', 'left' => '20%'],
                    ['top' => '65%', 'left' => '38%'],
                    ['top' => '40%', 'left' => '55%'],
                    ['top' => '30%', 'left' => '80%'],
                    ['top' => '70%', 'left' => '88%'],
                ] as $pin)
                    <span
                        class="absolute z-10 text-3xl text-[#315C46]"
                        style="top: {{ $pin['top'] }}; left: {{ $pin['left'] }};"
                    >
                        📍
                    </span>
                @endforeach

                {{-- Tombol zoom --}}
                <div class="absolute bottom-5 left-5 flex flex-col gap-1">
                    <button type="button" aria-label="Perbesar peta"
                            class="h-9 w-9 rounded-lg bg-white text-xl shadow">
                        +
                    </button>
                    <button type="button" aria-label="Perkecil peta"
                            class="h-9 w-9 rounded-lg bg-white text-xl shadow">
                        −
                    </button>
                </div>

                {{-- Informasi salah satu laporan --}}
                <div class="absolute left-[35%] top-[45%] z-20 flex max-w-[210px] items-center gap-2 rounded-xl bg-white p-3 shadow-lg">
                    <img
                        src="{{ asset('images/reports/report-cat.jpg') }}"
                        alt="Kucing terlantar"
                        class="h-10 w-10 rounded-lg object-cover"
                    >

                    <div class="min-w-0">
                        <p class="text-[10px] font-bold">
                            Kucing terlantar di Yogyakarta
                        </p>
                        <p class="text-[9px] text-gray-500">
                            Terverifikasi • 2 jam lalu
                        </p>
                    </div>
                </div>

            </div>
        </div>


        {{-- Laporan Terbaru --}}
        <div id="laporan" class="overflow-hidden rounded-2xl border border-gray-200 bg-white">

            <div class="flex items-center justify-between px-5 py-4">
                <h2 class="flex items-center gap-2 text-lg font-extrabold">
                    <span class="text-[#315C46]">⚑</span>
                    Laporan Terbaru
                </h2>

                <a href="#laporan"
                   class="text-xs font-semibold text-[#315C46] hover:underline">
                    Lihat Semua →
                </a>
            </div>

            @php
                $reports = [
                    [
                        'image' => 'report-cat-mini.jpg',
                        'title' => 'Kucing terlantar di Jalan Malioboro',
                        'location' => 'Yogyakarta',
                        'time' => '2 jam lalu',
                        'status' => 'Terverifikasi',
                    ],
                    [
                        'image' => 'report-dog.jpg',
                        'title' => 'Anjing sakit di Seturan',
                        'location' => 'Sleman',
                        'time' => '3 jam lalu',
                        'status' => 'Dalam Proses',
                    ],
                    [
                        'image' => 'report-kitten.jpg',
                        'title' => 'Anak kucing di area kampus',
                        'location' => 'Yogyakarta',
                        'time' => '5 jam lalu',
                        'status' => 'Terverifikasi',
                    ],
                ];
            @endphp

            <div class="px-4 pb-2">
                @foreach ($reports as $report)
                    <a href="#detail-laporan"
                       class="flex items-center gap-3 border-b border-gray-100 py-3 last:border-0">

                        <img
                            src="{{ asset('images/reports/' . $report['image']) }}"
                            alt="{{ $report['title'] }}"
                            class="h-[66px] w-[76px] shrink-0 rounded-xl object-cover"
                        >

                        <div class="min-w-0 flex-1">
                            <h3 class="line-clamp-1 text-sm font-bold text-[#252A26]">
                                {{ $report['title'] }}
                            </h3>

                            <p class="mt-1 text-xs text-gray-500">
                                📍 {{ $report['location'] }} • {{ $report['time'] }}
                            </p>

                            <span class="mt-1 inline-block rounded-full px-3 py-1 text-[10px] font-bold
                                {{ $report['status'] === 'Terverifikasi'
                                    ? 'bg-[#E4F0E6] text-[#315C46]'
                                    : 'bg-[#F1F4F0] text-[#252A26]' }}">
                                {{ $report['status'] }}
                            </span>
                        </div>

                        <span class="text-xl text-gray-500">›</span>
                    </a>
                @endforeach
            </div>

        </div>

    </section>


    {{-- ================= TENTANG PETRESCUE ================= --}}
    <section id="tentang" class="mx-auto grid max-w-[1440px] items-center gap-8 px-6 py-8 md:grid-cols-2 lg:px-12">

        <div class="overflow-hidden rounded-[28px]">
            <img
                src="{{ asset('images/home/home-about-cat.png') }}"
                alt="Kucing yang sedang dirawat"
                class="h-[260px] w-full object-cover md:h-[300px]"
            >
        </div>

        <div>
            <span class="inline-block rounded-full bg-[#E8F0E7] px-4 py-2 text-xs font-bold text-[#315C46]">
                Tentang PetRescue
            </span>

            <h2 class="mt-3 text-2xl font-extrabold leading-tight text-[#252A26] md:text-3xl">
                Platform digital untuk penyelamatan hewan di Indonesia
            </h2>

            <p class="mt-4 text-sm leading-relaxed text-[#252A26]/80 md:text-base">
                PetRescue adalah platform yang menghubungkan masyarakat,
                relawan, dan penampungan untuk menciptakan lingkungan
                yang lebih aman dan peduli terhadap hewan.
            </p>

            <a href="#cara-kerja"
               class="mt-5 inline-flex items-center gap-3 rounded-full bg-[#315C46] px-5 py-3 text-xs font-bold text-white transition hover:bg-[#252A26]">
                Pelajari Lebih Lanjut →
            </a>
        </div>

    </section>


    {{-- ================= CARA KERJA ================= --}}
    <section id="cara-kerja" class="mx-auto max-w-[1440px] px-6 py-8 lg:px-12">

        <div class="mb-8 flex items-center justify-center gap-4">
            <div class="h-px flex-1 bg-gray-300"></div>

            <h2 class="text-xl font-extrabold text-[#252A26] md:text-2xl">
                Cara Kerja PetRescue
            </h2>

            <div class="h-px flex-1 bg-gray-300"></div>
        </div>

        @php
            $steps = [
                [
                    'icon' => '📢',
                    'title' => '1. Laporkan Hewan',
                    'description' => 'Sampaikan laporan hewan melalui platform kami.',
                ],
                [
                    'icon' => '✓',
                    'title' => '2. Diverifikasi',
                    'description' => 'Laporan akan diperiksa oleh tim dan sistem kami.',
                ],
                [
                    'icon' => '🤝',
                    'title' => '3. Tindak Lanjut',
                    'description' => 'Relawan atau penampungan akan menangani laporan.',
                ],
                [
                    'icon' => '♡',
                    'title' => '4. Hewan Tertolong',
                    'description' => 'Bersama, kita wujudkan kehidupan yang lebih baik.',
                ],
            ];
        @endphp

        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($steps as $step)
                <div class="text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#E8F0E7] text-3xl font-bold text-[#315C46]">
                        {{ $step['icon'] }}
                    </div>

                    <h3 class="mt-3 font-extrabold text-[#252A26]">
                        {{ $step['title'] }}
                    </h3>

                    <p class="mx-auto mt-2 max-w-[220px] text-sm leading-relaxed text-[#252A26]/75">
                        {{ $step['description'] }}
                    </p>
                </div>
            @endforeach
        </div>

    </section>


    {{-- ================= CTA ================= --}}
    <section class="relative mx-auto my-8 flex max-w-[1360px] flex-col items-center justify-between gap-5 overflow-hidden rounded-[24px] bg-[#315C46] px-7 py-8 text-white md:flex-row md:px-8">

        <div class="relative z-10">
            <h2 class="text-2xl font-extrabold">
                Mari jadi bagian dari perubahan!
            </h2>

            <p class="mt-2 text-sm text-white/90">
                Laporkan, bantu, atau dukung misi kami untuk menyelamatkan lebih banyak hewan.
            </p>
        </div>

        <a href="{{ route('login') }}"
           class="relative z-10 inline-flex shrink-0 items-center gap-3 rounded-full bg-white px-6 py-3 text-sm font-bold text-[#252A26] transition hover:bg-[#E8F0E7]">
            Gabung Sekarang →
        </a>

        <span class="pointer-events-none absolute -right-5 -top-12 text-[130px] opacity-10">
            🐾
        </span>

    </section>

</main>

@endsection