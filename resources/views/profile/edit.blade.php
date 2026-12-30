
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Profil Saya — PetRescue')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white text-[#252A26]">

    {{-- HEADER --}}
    <header class="sticky top-0 z-50 border-b border-gray-100 bg-white">
        <div class="flex h-[70px] items-center justify-between px-6 lg:px-10">

            {{-- LOGO --}}
            <a href="{{ route('home') }}"
               class="flex items-center gap-2 text-xl font-extrabold">
                <span class="text-3xl text-[#315C46]">🐾</span>
                PetRescue
            </a>

            {{-- AKUN --}}
            <div class="flex items-center gap-4 sm:gap-6">

                <button type="button"
                        disabled
                        title="Pencarian akan tersedia nantinya"
                        class="text-gray-600 opacity-70">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24" stroke-width="2">
                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="round" d="m16 16 4 4"/>
                    </svg>
                </button>

                <div class="hidden h-8 w-px bg-gray-200 sm:block"></div>

                <details class="group relative">
                    <summary class="flex cursor-pointer list-none items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#315C46] font-bold text-white">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>

                        <span class="hidden text-sm font-semibold sm:block">
                            {{ $user->name }}
                        </span>

                        <svg class="h-4 w-4 transition group-open:rotate-180"
                             fill="none" stroke="currentColor"
                             viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="m6 9 6 6 6-6"/>
                        </svg>
                    </summary>

                    <div class="absolute right-0 mt-3 w-52 overflow-hidden rounded-xl border border-gray-100 bg-white shadow-lg">

                        <a href="{{ route('profile.edit') }}"
                           class="block px-4 py-3 text-sm font-medium text-[#315C46] hover:bg-gray-50">
                            Profil Saya
                        </a>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="w-full px-4 py-3 text-left text-sm font-semibold text-red-600 hover:bg-red-50">
                                Keluar
                            </button>
                        </form>

                    </div>
                </details>

            </div>
        </div>
    </header>


    {{-- LAYOUT UTAMA --}}
    <div class="flex min-h-[calc(100vh-70px)] flex-col lg:flex-row">

        {{-- SIDEBAR --}}
        <aside class="relative flex w-full shrink-0 flex-col border-b border-gray-100 bg-[#FCFCFC] lg:min-h-[780px] lg:w-[284px] lg:border-b-0 lg:border-r">

            <nav class="space-y-2 p-4 lg:p-6">

                {{-- PROFIL --}}
                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-4 rounded-xl bg-[#315C46] px-4 py-4 font-semibold text-white shadow-sm">
                    <svg class="h-6 w-6 shrink-0" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24"
                         stroke-width="2">
                        <circle cx="12" cy="8" r="4"/>
                        <path stroke-linecap="round"
                              d="M4 21a8 8 0 0 1 16 0"/>
                    </svg>
                    Profil Saya
                </a>

                {{-- KEAMANAN --}}
                <div class="flex items-center gap-4 rounded-xl px-4 py-3.5 text-gray-700">
                    <svg class="h-6 w-6 shrink-0" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24"
                         stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 3 4.5 6v5c0 5 3.2 8.5 7.5 10 4.3-1.5 7.5-5 7.5-10V6L12 3Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="m9 12 2 2 4-4"/>
                    </svg>
                    <span class="font-semibold">Keamanan Akun</span>
                </div>

                {{-- NOTIFIKASI --}}
                <div class="flex items-center gap-4 rounded-xl px-4 py-3.5 text-gray-700">
                    <svg class="h-6 w-6 shrink-0" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24"
                         stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                        <path stroke-linecap="round" d="M10 21h4"/>
                    </svg>
                    <span class="font-semibold">Notifikasi</span>
                </div>

                {{-- BANTUAN --}}
                <a href="{{ route('about') }}"
                   class="flex items-center gap-4 rounded-xl px-4 py-3.5 text-gray-700 transition hover:bg-[#E8F2EA]">
                    <svg class="h-6 w-6 shrink-0" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24"
                         stroke-width="2">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M9.5 9a2.5 2.5 0 1 1 4.2 1.8c-1.2 1-1.7 1.4-1.7 3"/>
                        <path stroke-linecap="round" d="M12 17h.01"/>
                    </svg>
                    <span class="font-semibold">Bantuan</span>
                </a>

            </nav>

            {{-- ILUSTRASI SIDEBAR --}}
            <div class="relative mt-auto hidden min-h-[250px] overflow-hidden bg-[#E8F2EA] px-8 py-7 lg:flex lg:flex-col lg:justify-end">

                <div class="absolute -left-12 -top-12 h-40 w-40 rounded-full bg-white/50"></div>

                <div class="relative mb-4 text-7xl text-[#9ACBAA]">
                    🐾
                </div>

                <p class="relative max-w-[190px] text-lg font-semibold leading-relaxed text-[#315C46]">
                    Bersama kita bisa membantu hewan lebih banyak.
                    <span class="ml-1">♡</span>
                </p>

            </div>

        </aside>


        {{-- KONTEN PROFIL --}}
        <main class="relative flex-1 overflow-hidden bg-white">

            {{-- DEKORASI --}}
            <div class="pointer-events-none absolute -right-20 -top-28 h-64 w-64 rounded-full bg-[#E8F2EA]"></div>
            <div class="pointer-events-none absolute -left-24 bottom-0 h-52 w-52 rounded-full bg-[#F0F7F1]"></div>

            <div class="relative mx-auto max-w-[1450px] px-5 py-10 sm:px-8 lg:px-10">

                {{-- JUDUL --}}
                <div class="mb-8">
                    <h1 class="text-3xl font-extrabold tracking-tight text-[#252A26] md:text-4xl">
                        Profil dan Pengaturan Akun
                    </h1>

                    <p class="mt-2 text-base text-gray-500 md:text-lg">
                        Kelola informasi akun dan preferensi Anda di PetRescue.
                    </p>
                </div>


                {{-- GRID KONTEN --}}
                <div class="grid items-start gap-7 xl:grid-cols-[1fr_1.15fr]">

                    {{-- KARTU INFORMASI PROFIL --}}
                    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-7">

                        <div class="mb-6 flex items-center gap-3">
                            <svg class="h-8 w-8 text-[#315C46]" fill="currentColor"
                                 viewBox="0 0 24 24">
                                <path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm0 2c-5 0-9 2.5-9 5.5V22h18v-2.5c0-3-4-5.5-9-5.5Z"/>
                            </svg>

                            <h2 class="text-xl font-bold text-[#252A26]">
                                Informasi Profil
                            </h2>
                        </div>


                        {{-- IDENTITAS PENGGUNA --}}
                        <div class="mb-6 flex items-center gap-5 border-b border-gray-200 pb-6">

                            <div class="relative shrink-0">
                                <div class="flex h-28 w-28 items-center justify-center rounded-full bg-[#315C46] text-5xl font-bold text-white">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>

                                <span class="absolute bottom-0 right-0 flex h-9 w-9 items-center justify-center rounded-full border-2 border-white bg-white text-lg shadow">
                                    📷
                                </span>
                            </div>

                            <div class="min-w-0">
                                <h3 class="truncate text-2xl font-extrabold text-[#252A26]">
                                    {{ $user->name }}
                                </h3>

                                <p class="mt-1 break-all text-sm text-gray-500">
                                    {{ $user->email }}
                                </p>

                                <span class="mt-3 inline-flex rounded-full bg-[#DDF0E2] px-4 py-1.5 text-sm font-semibold text-[#315C46]">
                                    Pelapor
                                </span>
                            </div>

                        </div>


                        {{-- NOTIFIKASI BERHASIL --}}
                        @if (session('success'))
                            <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                                {{ session('success') }}
                            </div>
                        @endif

                        {{-- VALIDASI --}}
                        @if ($errors->any())
                            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                                @foreach ($errors->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach
                            </div>
                        @endif


                        {{-- FORM --}}
                        <form action="{{ route('profile.update') }}"
                              method="POST"
                              class="space-y-5">

                            @csrf
                            @method('PUT')

                            {{-- NAMA --}}
                            <div>
                                <label for="name"
                                       class="mb-2 flex items-center gap-3 text-sm font-bold text-[#252A26]">
                                    <span class="text-xl">👤</span>
                                    Nama Lengkap
                                </label>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name', $user->name) }}"
                                    maxlength="100"
                                    required
                                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-[#315C46] focus:ring-2 focus:ring-[#315C46]/10"
                                >
                            </div>

                            {{-- EMAIL --}}
                            <div>
                                <label for="email"
                                       class="mb-2 flex items-center gap-3 text-sm font-bold text-[#252A26]">
                                    <span class="text-xl">✉</span>
                                    Email
                                </label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email', $user->email) }}"
                                    readonly
                                    class="w-full cursor-not-allowed rounded-xl border border-gray-200 bg-gray-100 px-4 py-3 text-sm text-gray-500 outline-none"
                                >

                                <p class="mt-1 text-xs text-gray-400">
                                    Email akun saat ini tidak dapat diubah dari halaman ini.
                                </p>
                            </div>

                            {{-- NOMOR TELEPON --}}
                            <div>
                                <label for="phone"
                                       class="mb-2 flex items-center gap-3 text-sm font-bold text-[#252A26]">
                                    <span class="text-xl">☎</span>
                                    Nomor Telepon
                                </label>

                                <input
                                    type="tel"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone', $user->phone) }}"
                                    placeholder="Masukkan nomor telepon"
                                    maxlength="20"
                                    required
                                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-[#315C46] focus:ring-2 focus:ring-[#315C46]/10"
                                >
                            </div>

                            {{-- SIMPAN --}}
                            <button
                                type="submit"
                                class="inline-flex w-full items-center justify-center gap-3 rounded-full bg-[#315C46] px-7 py-4 font-bold text-white transition hover:bg-[#252A26] active:scale-[0.98] sm:w-auto"
                            >
                                <svg class="h-5 w-5" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24"
                                     stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M5 3h12l4 4v14H3V3h2Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M7 3v6h10V3M7 21v-7h10v7"/>
                                </svg>
                                Simpan Perubahan
                            </button>

                        </form>

                    </section>


                    {{-- KOLOM KANAN --}}
                    <div class="space-y-5">

                        {{-- KEAMANAN AKUN --}}
                        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-7">

                            <div class="mb-5 flex items-center gap-3">
                                <svg class="h-8 w-8 text-[#315C46]" fill="currentColor"
                                     viewBox="0 0 24 24">
                                    <path d="M12 2 3 6v6c0 5.5 3.8 9 9 11 5.2-2 9-5.5 9-11V6l-9-4Zm-1 14-4-4 1.4-1.4L11 13.2l4.6-4.6L17 10l-6 6Z"/>
                                </svg>

                                <h2 class="text-xl font-bold">
                                    Keamanan Akun
                                </h2>
                            </div>

                            {{-- UBAH PASSWORD --}}
                            <div class="flex flex-col justify-between gap-4 border-b border-gray-200 py-4 sm:flex-row sm:items-center">

                                <div class="flex items-start gap-4">
                                    <span class="text-2xl">🔒</span>

                                    <div>
                                        <h3 class="font-bold">Ubah Password</h3>
                                        <p class="mt-1 text-sm text-gray-500">
                                            Gunakan password yang kuat dan unik.
                                        </p>
                                    </div>
                                </div>

                                <span class="shrink-0 rounded-xl border border-[#B8D9C3] px-6 py-3 text-center text-sm font-semibold text-[#315C46]">
                                    Segera Hadir
                                </span>

                            </div>

                            {{-- AKTIVITAS --}}
                            <div class="flex flex-col justify-between gap-4 pt-5 sm:flex-row sm:items-center">

                                <div class="flex items-start gap-4">
                                    <span class="text-2xl">🛡️</span>

                                    <div>
                                        <h3 class="font-bold">Aktivitas Akun</h3>
                                        <p class="mt-1 text-sm text-gray-500">
                                            Lihat aktivitas terbaru pada akun Anda.
                                        </p>
                                    </div>
                                </div>

                                <span class="shrink-0 rounded-xl border border-[#B8D9C3] px-6 py-3 text-center text-sm font-semibold text-[#315C46]">
                                    Segera Hadir
                                </span>

                            </div>

                        </section>


                        {{-- PENGATURAN NOTIFIKASI --}}
                        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-7">

                            <div class="flex items-start justify-between gap-4">

                                <div class="flex items-start gap-4">
                                    <span class="text-3xl text-[#315C46]">🔔</span>

                                    <div>
                                        <h2 class="text-xl font-bold">
                                            Pengaturan Notifikasi
                                        </h2>

                                        <p class="mt-2 max-w-md text-sm leading-relaxed text-gray-500">
                                            Atur preferensi notifikasi Anda, seperti notifikasi adopsi, laporan, dan update lainnya.
                                        </p>
                                    </div>
                                </div>

                                <span class="mt-2 shrink-0 rounded-full bg-gray-200 px-3 py-1 text-xs font-semibold text-gray-600">
                                    Segera Hadir
                                </span>

                            </div>

                        </section>


                        {{-- BANTUAN --}}
                        <section class="rounded-2xl bg-[#E8F2EA] p-6 sm:p-7">

                            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

                                <div class="flex items-start gap-4">
                                    <span class="text-3xl text-[#315C46]">ⓘ</span>

                                    <div>
                                        <h3 class="font-bold text-[#315C46]">
                                            Butuh bantuan?
                                        </h3>

                                        <p class="mt-1 max-w-md text-sm leading-relaxed text-gray-600">
                                            Jika Anda mengalami kendala, silakan kunjungi halaman Tentang Kami.
                                        </p>
                                    </div>
                                </div>

                                <a href="{{ route('about') }}"
                                   class="shrink-0 rounded-xl border border-[#9ACBAA] bg-white/60 px-5 py-3 text-center text-sm font-semibold text-[#315C46] transition hover:bg-white">
                                    Buka Bantuan
                                </a>

                            </div>

                        </section>

                    </div>

                </div>

            </div>

        </main>

    </div>


    {{-- FOOTER PETRESCUE --}}
    @include('components.footer')

</body>
</html>
