
@extends('layouts.app')

@section('title', 'Masuk — PetRescue')

@section('content')

<main class="relative isolate min-h-[calc(100vh-70px)] overflow-hidden bg-white">

    {{-- Dekorasi background --}}
    <div class="pointer-events-none absolute -left-24 -top-20 -z-10 h-80 w-80 rounded-full bg-[#E8F2EA]"></div>
    <div class="pointer-events-none absolute -bottom-36 -right-24 -z-10 h-96 w-96 rounded-full bg-[#E8F2EA]"></div>

    <div class="mx-auto grid min-h-[760px] max-w-[1440px] items-center gap-10 px-6 py-12 lg:grid-cols-2 lg:px-12">

        {{-- ================= BAGIAN KIRI ================= --}}
        <section class="relative flex min-h-[620px] flex-col justify-center">

            {{-- Dekorasi telapak kaki --}}
            <span class="absolute left-0 top-0 text-6xl text-[#B8D9C3] opacity-70">
                🐾
            </span>

            <span class="absolute right-5 top-[35%] rotate-12 text-5xl text-[#315C46]">
                ♡
            </span>

            {{-- Teks sambutan --}}
            <div class="relative z-10 max-w-[570px] pt-16">

                <h1 class="text-4xl font-extrabold leading-[1.15] tracking-tight text-[#252A26] md:text-5xl lg:text-[54px]">
                    Selamat Datang di
                    <span class="block text-5xl text-[#315C46] md:text-6xl lg:text-[72px]">
                        PetRescue!
                    </span>
                </h1>

                <p class="mt-5 max-w-[440px] text-lg leading-relaxed text-[#252A26]/80 md:text-xl">
                    Bersama kita bisa menyelamatkan hewan terlantar
                    dan memberikan mereka kehidupan yang lebih baik.
                </p>

            </div>

            {{-- Ilustrasi hewan --}}
            <div class="relative mt-8 flex flex-1 items-end">

                <div class="absolute bottom-0 left-0 h-[390px] w-[90%] rounded-t-[45%] bg-[#E5F1E8]"></div>

                <img
                    src="{{ asset('images/auth/login-pets.png') }}"
                    alt="Anjing dan kucing PetRescue"
                    class="relative z-10 max-h-[470px] w-full object-contain object-bottom"
                >

            </div>

            {{-- Dekorasi tambahan --}}
            <span class="absolute bottom-20 right-5 text-5xl text-[#B8D9C3]">
                🐾
            </span>

        </section>


        {{-- ================= BAGIAN KANAN ================= --}}
        <section class="flex items-center justify-center py-8">

            <div class="w-full max-w-[520px] rounded-[28px] border border-gray-100 bg-white p-7 shadow-[0_8px_35px_rgba(0,0,0,0.07)] sm:p-10">

                {{-- Judul --}}
                <div class="mb-8">
                    <h2 class="text-3xl font-extrabold text-[#252A26] md:text-4xl">
                        Masuk ke Akun Anda
                    </h2>

                    <p class="mt-2 text-base text-gray-500 md:text-lg">
                        Akses fitur PetRescue untuk melanjutkan.
                    </p>
                </div>


                {{-- Pesan error --}}
                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif


                {{-- Form Login --}}
                <form method="POST" action="{{ url('/login') }}">
                    @csrf

                    {{-- Email --}}
                    <div class="mb-6">
                        <label for="email" class="mb-2 block text-base font-bold text-[#252A26]">
                            Email
                        </label>

                        <div class="relative">
                            <span class="pointer-events-none absolute left-5 top-1/2 -translate-y-1/2 text-xl text-[#252A26]">
                                ✉
                            </span>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Masukkan email Anda"
                                autocomplete="email"
                                required
                                class="w-full rounded-xl border border-gray-300 bg-white py-4 pl-14 pr-4 text-sm outline-none transition placeholder:text-gray-400 focus:border-[#315C46] focus:ring-2 focus:ring-[#315C46]/10"
                            >
                        </div>
                    </div>


                    {{-- Password --}}
                    <div class="mb-5">
                        <label for="password" class="mb-2 block text-base font-bold text-[#252A26]">
                            Password
                        </label>

                        <div class="relative">
                            <span class="pointer-events-none absolute left-5 top-1/2 -translate-y-1/2 text-xl text-[#252A26]">
                                🔒
                            </span>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password Anda"
                                autocomplete="current-password"
                                required
                                class="w-full rounded-xl border border-gray-300 bg-white py-4 pl-14 pr-14 text-sm outline-none transition placeholder:text-gray-400 focus:border-[#315C46] focus:ring-2 focus:ring-[#315C46]/10"
                            >

                            <button
                                type="button"
                                id="togglePassword"
                                aria-label="Tampilkan password"
                                class="absolute right-5 top-1/2 -translate-y-1/2 text-lg text-gray-500 hover:text-[#315C46]"
                            >
                                ◉
                            </button>
                        </div>
                    </div>


                    {{-- Ingat Saya dan Lupa Password --}}
                    <div class="mb-7 flex flex-wrap items-center justify-between gap-3">

                        <label class="flex cursor-pointer items-center gap-3 text-sm text-[#252A26]">
                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                class="h-5 w-5 rounded border-gray-300 accent-[#315C46]"
                            >
                            Ingat saya
                        </label>

                        <a
                            href="{{ url('/lupa-password') }}"
                            class="text-sm font-semibold text-[#315C46] hover:underline"
                        >
                            Lupa password?
                        </a>

                    </div>


                    {{-- Tombol Masuk --}}
                    <button
                        type="submit"
                        class="flex w-full items-center justify-center gap-3 rounded-full bg-[#315C46] px-6 py-4 font-bold text-white transition duration-200 hover:bg-[#252A26] active:scale-[0.98]"
                    >
                        <span class="text-xl">↪</span>
                        Masuk
                    </button>

                </form>


                {{-- Pembatas --}}
                <div class="my-7 flex items-center gap-4">
                    <div class="h-px flex-1 bg-gray-300"></div>
                    <span class="text-sm text-gray-500">atau</span>
                    <div class="h-px flex-1 bg-gray-300"></div>
                </div>


                {{-- Login Google --}}
                <a
                    href="{{ url('/auth/google') }}"
                    class="flex w-full items-center justify-center gap-3 rounded-full border border-[#252A26]/40 px-5 py-4 text-sm font-semibold text-[#252A26] transition hover:bg-gray-50"
                >
                    <span class="text-xl font-extrabold text-[#4285F4]">G</span>
                    Masuk dengan Google
                </a>


                {{-- Daftar Akun --}}
                <p class="mt-8 text-center text-sm text-[#252A26]">
                    Belum punya akun?

                    <a
                        href="{{ url('/register') }}"
                        class="ml-1 font-semibold text-[#315C46] underline underline-offset-2 hover:text-[#252A26]"
                    >
                        Daftar sekarang
                    </a>
                </p>

            </div>

        </section>

    </div>

</main>


{{-- Script tampil/sembunyikan password --}}
<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', function () {
        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';

        this.textContent = isPassword ? '◎' : '◉';
        this.setAttribute(
            'aria-label',
            isPassword ? 'Sembunyikan password' : 'Tampilkan password'
        );
    });
</script>

@endsection
