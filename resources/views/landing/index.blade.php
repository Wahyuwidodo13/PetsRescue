
@extends('layouts.app')

@section('title', 'PetRescue - Selamatkan Hewan, Bangun Kepedulian')

@section('content')

{{-- =====================================================
     HERO SECTION
===================================================== --}}
<section class="overflow-hidden bg-white">
    <div class="mx-auto grid max-w-7xl items-center gap-8 px-6 py-10 lg:grid-cols-2 lg:gap-12 lg:px-8 lg:py-14">

        {{-- HERO TEXT --}}
        <div class="relative z-10">

            <div class="mb-5 inline-flex items-center gap-2 rounded-full bg-[#E8F1E8] px-4 py-2 text-xs font-semibold text-forest md:text-sm">
                <span>🐾</span>
                Bersama untuk hewan yang lebih baik
            </div>

            <h1 class="text-4xl font-extrabold leading-[1.12] tracking-tight text-charcoal sm:text-5xl lg:text-[52px]">
                PetRescue
                <br>
                Selamatkan Hewan,
                <br>
                <span class="text-forest">
                    Bangun Kepedulian
                </span>
            </h1>

            <p class="mt-6 max-w-lg text-base leading-relaxed text-charcoal/80">
                Laporkan, pantau, dan bantu hewan terlantar
                melalui platform digital yang mudah dan terpercaya.
            </p>

            <div class="mt-7 flex flex-wrap items-center gap-5">

                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-3 rounded-full bg-forest px-7 py-3.5 text-sm font-semibold text-white transition hover:opacity-90">

                    Jelajahi PetRescue

                    <svg class="h-5 w-5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-width="2"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>
                </a>

                <a href="#tentang"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-forest transition hover:opacity-70">

                    <svg class="h-6 w-6"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" stroke-width="2"/>
                        <path d="m10 8 5 4-5 4V8Z" fill="currentColor"/>
                    </svg>

                    Pelajari Lebih Lanjut
                </a>

            </div>
        </div>

        {{-- HERO IMAGE --}}
        <div class="relative flex min-h-[320px] items-end justify-center lg:min-h-[430px]">

            {{-- Dekorasi background tanpa bingkai --}}
            <div class="absolute bottom-0 right-0 h-[85%] w-[90%] rounded-tl-[45%] rounded-tr-[40%] bg-[#E8F1E8]">
            </div>

            <img
                src="{{ asset('images/landing/landing-hero-pets.png') }}"
                alt="Anjing dan kucing PetRescue"
                class="relative z-10 h-[320px] w-full object-contain object-bottom sm:h-[380px] lg:h-[430px]"
            >

        </div>
    </div>
</section>


{{-- =====================================================
     KEUNGGULAN PETRESCUE
===================================================== --}}
<section class="bg-white py-7">

    <div class="mx-auto grid max-w-7xl grid-cols-2 px-6 lg:grid-cols-4 lg:px-8">

        @php
            $features = [
                [
                    'icon' => 'shield',
                    'title' => 'Laporan Terverifikasi',
                    'description' => 'Setiap laporan melalui proses verifikasi yang ketat'
                ],
                [
                    'icon' => 'location',
                    'title' => 'Peta Interaktif',
                    'description' => 'Temukan laporan hewan di sekitar Anda'
                ],
                [
                    'icon' => 'users',
                    'title' => 'Kolaborasi Komunitas',
                    'description' => 'Bersama relawan dan penampungan hewan'
                ],
                [
                    'icon' => 'heart',
                    'title' => 'Selamatkan Lebih Banyak',
                    'description' => 'Wujudkan lingkungan lebih peduli terhadap hewan'
                ],
            ];
        @endphp

        @foreach($features as $index => $feature)

            <div class="border-charcoal/20 px-4 py-5 text-center
                {{ $index % 2 == 0 ? 'border-r' : '' }}
                {{ $index < 2 ? 'border-b lg:border-b-0' : '' }}
                {{ $index < 3 ? 'lg:border-r' : 'lg:border-r-0' }}">

                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-[#E8F1E8]">

                    @if($feature['icon'] === 'shield')

                        <svg class="h-8 w-8 text-forest"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-width="2"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M12 3 4 6v5c0 5 3.5 8 8 10 4.5-2 8-5 8-10V6l-8-3Z"/>
                            <path stroke-width="2"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="m8.5 12 2.5 2.5 4.5-5"/>
                        </svg>

                    @elseif($feature['icon'] === 'location')

                        <svg class="h-8 w-8 text-forest"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-width="2"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                            <circle cx="12" cy="10" r="2.5" stroke-width="2"/>
                        </svg>

                    @elseif($feature['icon'] === 'users')

                        <svg class="h-8 w-8 text-forest"
                             fill="currentColor"
                             viewBox="0 0 24 24">
                            <circle cx="9" cy="7" r="4"/>
                            <circle cx="18" cy="9" r="3"/>
                            <path d="M1 20c0-4 3.5-7 8-7s8 3 8 7v1H1v-1Z"/>
                            <path d="M17 14c3.5 0 6 2.5 6 5v2h-4v-1c0-2-1-4-2-6Z"/>
                        </svg>

                    @else

                        <svg class="h-8 w-8 text-forest"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-width="2.5"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>
                        </svg>

                    @endif
                </div>

                <h3 class="text-sm font-bold text-charcoal md:text-base">
                    {{ $feature['title'] }}
                </h3>

                <p class="mx-auto mt-2 max-w-[220px] text-xs leading-relaxed text-charcoal/80 md:text-sm">
                    {{ $feature['description'] }}
                </p>

            </div>

        @endforeach

    </div>
</section>


{{-- =====================================================
     TENTANG PETRESCUE
===================================================== --}}
<section id="tentang" class="bg-white py-8 lg:py-10">

    <div class="mx-auto grid max-w-7xl items-center gap-8 px-6 md:grid-cols-2 lg:gap-10 lg:px-8">

        {{-- ABOUT IMAGE --}}
        <div class="relative">

            <img
                src="{{ asset('images/landing/landing-about-dog.png') }}"
                alt="Anak anjing yang membutuhkan perhatian"
                class="h-[280px] w-full rounded-[32px] object-cover md:h-[320px] lg:rounded-[38px]"
            >

        </div>

        {{-- ABOUT TEXT --}}
        <div>

            <span class="inline-block rounded-full bg-[#E8F1E8] px-4 py-2 text-sm font-semibold text-forest">
                Tentang PetRescue
            </span>

            <h2 class="mt-3 text-2xl font-extrabold leading-tight text-charcoal md:text-3xl">
                Platform untuk masa depan
                hewan yang lebih baik
            </h2>

            <p class="mt-3 text-sm leading-relaxed text-charcoal/80 md:text-base">
                PetRescue hadir sebagai solusi digital untuk membantu
                hewan terlantar di Indonesia. Dengan teknologi dan
                kolaborasi masyarakat, kami berkomitmen untuk
                menyelamatkan lebih banyak hewan dan menciptakan
                lingkungan yang lebih peduli.
            </p>

            <a href="{{ route('home') }}"
               class="mt-4 inline-flex items-center gap-3 rounded-full bg-forest px-6 py-3 text-sm font-semibold text-white transition hover:opacity-90">

                Tentang Kami

                <svg class="h-4 w-4"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-width="2"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M5 12h14m-6-6 6 6-6 6"/>
                </svg>

            </a>

        </div>

    </div>
</section>


{{-- =====================================================
     STATISTIK PETRESCUE
===================================================== --}}
<section class="bg-white py-3">

    <div class="mx-auto max-w-7xl px-6 lg:px-8">

        <div class="grid grid-cols-2 rounded-[24px] bg-[#EAF3E9] px-4 py-5 lg:grid-cols-4">

            @php
                $statistics = [
                    ['number' => '10.000+', 'label' => 'Hewan Terbantu', 'icon' => 'paw'],
                    ['number' => '5.000+', 'label' => 'Relawan Aktif', 'icon' => 'users'],
                    ['number' => '500+', 'label' => 'Penampungan Terdaftar', 'icon' => 'home'],
                    ['number' => '99%', 'label' => 'Tingkat Keberhasilan', 'icon' => 'star'],
                ];
            @endphp

            @foreach($statistics as $index => $stat)

                <div class="flex items-center justify-center gap-3 border-charcoal/20 px-3 py-3
                    {{ $index % 2 == 0 ? 'border-r' : '' }}
                    {{ $index < 2 ? 'border-b lg:border-b-0' : '' }}
                    {{ $index < 3 ? 'lg:border-r' : 'lg:border-r-0' }}">

                    <div class="text-forest">

                        @if($stat['icon'] === 'paw')
                            <span class="text-3xl">🐾</span>

                        @elseif($stat['icon'] === 'users')
                            <svg class="h-8 w-8" fill="currentColor" viewBox="0 0 24 24">
                                <circle cx="9" cy="7" r="4"/>
                                <circle cx="18" cy="9" r="3"/>
                                <path d="M1 20c0-4 3.5-7 8-7s8 3 8 7v1H1v-1Z"/>
                                <path d="M17 14c3.5 0 6 2.5 6 5v2h-4v-1c0-2-1-4-2-6Z"/>
                            </svg>

                        @elseif($stat['icon'] === 'home')
                            <svg class="h-8 w-8" fill="currentColor" viewBox="0 0 24 24">
                                <path d="m12 3 10 8h-3v9h-6v-6h-3v6H4v-9H1l11-8Z"/>
                            </svg>

                        @else
                            <svg class="h-8 w-8" fill="currentColor" viewBox="0 0 24 24">
                                <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.9L12 17.8l-6.2 3.3L7 14.2 2 9.3l6.9-1L12 2Z"/>
                            </svg>
                        @endif

                    </div>

                    <div>
                        <h3 class="text-xl font-extrabold text-charcoal md:text-2xl">
                            {{ $stat['number'] }}
                        </h3>

                        <p class="text-[10px] text-charcoal/80 md:text-xs">
                            {{ $stat['label'] }}
                        </p>
                    </div>

                </div>

            @endforeach

        </div>
    </div>
</section>


{{-- =====================================================
     CALL TO ACTION
===================================================== --}}
<section class="bg-white py-5">

    <div class="mx-auto max-w-7xl px-6 lg:px-8">

        <div class="relative flex flex-col items-center justify-between gap-7 overflow-hidden rounded-[25px] bg-forest px-7 py-7 md:flex-row md:px-12 md:py-8">

            {{-- DECORATION --}}
            <div class="absolute -bottom-3 -left-3 text-7xl text-white/15">
                ♡
            </div>

            <div class="absolute -bottom-3 right-5 text-7xl text-white/15">
                🐾
            </div>

            {{-- CTA TEXT --}}
            <div class="relative z-10 max-w-2xl">

                <h2 class="text-2xl font-extrabold leading-tight text-white md:text-3xl">
                    Tunggu apalagi?
                    <br>
                    Bersama PetRescue, kita bisa membuat
                    perubahan nyata untuk mereka!
                </h2>

            </div>

            {{-- CTA BUTTON --}}
            <a href="{{ route('home') }}"
               class="relative z-10 inline-flex shrink-0 items-center gap-3 rounded-full bg-white px-7 py-3.5 text-sm font-bold text-charcoal transition hover:bg-[#EAF3E9]">

                <svg class="h-4 w-4"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-width="2"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M3 11v2l17 6V5L3 11Z M7 13v6"/>
                </svg>

                Jelajahi PetRescue

                <svg class="h-4 w-4"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-width="2"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M5 12h14m-6-6 6 6-6 6"/>
                </svg>

            </a>

        </div>

    </div>
</section>

@endsection