
@extends('layouts.app')

@section('title', 'Daftar Akun — PetRescue')

@section('content')

<main class="relative isolate min-h-[calc(100vh-70px)] overflow-hidden bg-white">

    {{-- DEKORASI BACKGROUND --}}
    <div class="pointer-events-none absolute -left-24 -top-20 -z-10 h-80 w-80 rounded-full bg-[#E8F2EA]"></div>
    <div class="pointer-events-none absolute -bottom-36 -right-24 -z-10 h-96 w-96 rounded-full bg-[#E8F2EA]"></div>

    <section class="mx-auto grid min-h-[760px] max-w-[1440px] items-center gap-10 px-6 py-12 lg:grid-cols-2 lg:px-12">

        {{-- BAGIAN ILUSTRASI --}}
        <div class="hidden flex-col items-center justify-center lg:flex">
            <div class="max-w-lg text-center">

                <img
                    src="{{ asset('images/auth/login-pets.png') }}"
                    alt="Ilustrasi hewan PetRescue"
                    class="mx-auto w-full max-w-md object-contain"
                >

                <h1 class="mt-8 text-3xl font-bold leading-snug text-[#252A26]">
                    Jadilah Bagian dari
                    <span class="text-[#315C46]">PetRescue</span>
                </h1>

                <p class="mx-auto mt-4 max-w-md text-base leading-relaxed text-gray-500">
                    Bersama kita dapat membantu hewan terlantar
                    mendapatkan pertolongan dan kehidupan yang lebih baik.
                </p>

            </div>
        </div>

        {{-- BAGIAN FORM REGISTRASI --}}
        <div class="mx-auto w-full max-w-[520px] rounded-[28px] border border-gray-100 bg-white p-7 shadow-[0_8px_35px_rgba(0,0,0,0.07)] sm:p-10">

            {{-- JUDUL --}}
            <div class="mb-8">

                <a
                    href="{{ route('landing') }}"
                    class="inline-flex items-center gap-2 text-sm font-medium text-[#315C46] hover:underline"
                >
                    <span aria-hidden="true">&larr;</span>
                    Kembali ke Beranda
                </a>

                <h2 class="mt-7 text-3xl font-extrabold text-[#252A26] md:text-4xl">
                    Buat Akun
                </h2>

                <p class="mt-2 text-base text-gray-500">
                    Daftar sekarang dan mulai berkontribusi
                    untuk membantu hewan yang membutuhkan.
                </p>

            </div>

            {{-- PESAN VALIDASI --}}
            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- PESAN SUKSES --}}
            @if (session('success'))
                <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- FORM REGISTRASI --}}
            <form
                id="registerForm"
                action="{{ route('register.store') }}"
                method="POST"
                class="space-y-5"
            >
                @csrf

                {{-- NAMA LENGKAP --}}
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-[#252A26]">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        autocomplete="name"
                        maxlength="100"
                        required
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-[#252A26] outline-none transition placeholder:text-gray-400 focus:border-[#315C46] focus:ring-2 focus:ring-[#315C46]/10"
                    >
                </div>

                {{-- EMAIL --}}
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-[#252A26]">
                        Alamat Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        autocomplete="email"
                        maxlength="255"
                        required
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-[#252A26] outline-none transition placeholder:text-gray-400 focus:border-[#315C46] focus:ring-2 focus:ring-[#315C46]/10"
                    >

                    <p class="mt-2 text-xs text-gray-500">
                        Gunakan email aktif untuk masuk ke akun PetRescue.
                    </p>
                </div>

                {{-- NOMOR WHATSAPP --}}
                <div>
                    <label for="phone" class="mb-2 block text-sm font-semibold text-[#252A26]">
                        Nomor WhatsApp
                    </label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="Contoh: 081234567890"
                        autocomplete="tel"
                        maxlength="20"
                        required
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-[#252A26] outline-none transition placeholder:text-gray-400 focus:border-[#315C46] focus:ring-2 focus:ring-[#315C46]/10"
                    >
                </div>

                {{-- KATA SANDI --}}
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-[#252A26]">
                        Kata Sandi
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        autocomplete="new-password"
                        minlength="8"
                        required
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-[#252A26] outline-none transition placeholder:text-gray-400 focus:border-[#315C46] focus:ring-2 focus:ring-[#315C46]/10"
                    >
                </div>

                {{-- KONFIRMASI KATA SANDI --}}
                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-[#252A26]">
                        Konfirmasi Kata Sandi
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Masukkan ulang kata sandi"
                        autocomplete="new-password"
                        minlength="8"
                        required
                        class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm text-[#252A26] outline-none transition placeholder:text-gray-400 focus:border-[#315C46] focus:ring-2 focus:ring-[#315C46]/10"
                    >
                </div>

                {{-- PERSETUJUAN --}}
                <div class="flex items-start gap-3">

                    <input
                        type="checkbox"
                        id="agreement"
                        name="agreement"
                        value="1"
                        required
                        @checked(old('agreement'))
                        class="mt-1 h-4 w-4 rounded border-gray-300 accent-[#315C46] focus:ring-[#315C46]"
                    >

                    <label for="agreement" class="text-xs leading-relaxed text-gray-500">
                        Saya menyetujui ketentuan penggunaan dan kebijakan
                        privasi PetRescue.
                    </label>

                </div>

                {{-- TOMBOL DAFTAR --}}
                <button
                    type="submit"
                    class="flex w-full items-center justify-center gap-3 rounded-full bg-[#315C46] px-6 py-4 font-bold text-white transition duration-200 hover:bg-[#252A26] active:scale-[0.98]"
                >
                    Daftar Sekarang
                </button>

            </form>

            {{-- LOGIN --}}
            <p class="mt-7 text-center text-sm text-gray-500">
                Sudah memiliki akun?

                <a
                    href="{{ route('login') }}"
                    class="font-semibold text-[#315C46] hover:underline"
                >
                    Masuk
                </a>
            </p>

        </div>

    </section>
</main>

@endsection
