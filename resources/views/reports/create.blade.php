@extends('layouts.app')

@section('title', 'Laporkan Hewan — PetRescue')

@section('content')

<main class="min-h-screen bg-[#F8FAF8] px-5 py-10">
    <div class="mx-auto max-w-4xl">

        {{-- Header --}}
        <div class="mb-8">
            <a href="{{ route('home') }}"
               class="mb-5 inline-flex items-center gap-2 text-sm font-semibold text-[#315C46] hover:underline">
                ← Kembali ke Beranda
            </a>

            <span class="block text-sm font-bold text-[#315C46]">
                BANTU SELAMATKAN HEWAN
            </span>

            <h1 class="mt-2 text-3xl font-extrabold text-[#252A26] md:text-4xl">
                Laporkan Hewan
            </h1>

            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-gray-600 md:text-base">
                Temukan hewan yang terlantar, sakit, atau membutuhkan pertolongan?
                Isi formulir berikut agar tim PetRescue dapat menindaklanjuti laporanmu.
            </p>
        </div>

        {{-- Notifikasi berhasil --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                <div class="flex items-start gap-3">
                    <span class="text-lg">✓</span>
                    <div>
                        <p class="font-bold">Laporan berhasil dikirim!</p>
                        <p class="mt-1">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Notifikasi error --}}
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="font-bold">Ada beberapa data yang perlu diperbaiki:</p>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('reports.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6">

            @csrf

            {{-- INFORMASI HEWAN --}}
            <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm md:p-8">

                <div class="mb-6">
                    <h2 class="text-lg font-extrabold text-[#252A26]">
                        01. Informasi Hewan
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Jelaskan hewan yang membutuhkan pertolongan.
                    </p>
                </div>

                <div class="space-y-5">

                    <div>
                        <label for="title" class="mb-2 block text-sm font-bold text-[#252A26]">
                            Judul Laporan <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="title"
                            name="title"
                            type="text"
                            value="{{ old('title') }}"
                            placeholder="Contoh: Kucing terlantar di sekitar pasar"
                            required
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-[#315C46] focus:ring-2 focus:ring-[#315C46]/10"
                        >
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">

                        <div>
                            <label for="animal_type" class="mb-2 block text-sm font-bold text-[#252A26]">
                                Jenis Hewan <span class="text-red-500">*</span>
                            </label>
                            <select
                                id="animal_type"
                                name="animal_type"
                                required
                                class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm outline-none focus:border-[#315C46] focus:ring-2 focus:ring-[#315C46]/10"
                            >
                                <option value="">Pilih jenis hewan</option>
                                @foreach (['Kucing', 'Anjing', 'Burung', 'Kelinci', 'Reptil', 'Lainnya'] as $animal)
                                    <option value="{{ $animal }}" @selected(old('animal_type') === $animal)>
                                        {{ $animal }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="animal_name" class="mb-2 block text-sm font-bold text-[#252A26]">
                                Nama Hewan
                            </label>
                            <input
                                id="animal_name"
                                name="animal_name"
                                type="text"
                                value="{{ old('animal_name') }}"
                                placeholder="Jika diketahui"
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-[#315C46] focus:ring-2 focus:ring-[#315C46]/10"
                            >
                        </div>

                        <div>
                            <label for="color" class="mb-2 block text-sm font-bold text-[#252A26]">
                                Warna atau Ciri Fisik
                            </label>
                            <input
                                id="color"
                                name="color"
                                type="text"
                                value="{{ old('color') }}"
                                placeholder="Contoh: Putih dengan belang cokelat"
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-[#315C46] focus:ring-2 focus:ring-[#315C46]/10"
                            >
                        </div>

                        <div>
                            <label for="condition" class="mb-2 block text-sm font-bold text-[#252A26]">
                                Kondisi Hewan <span class="text-red-500">*</span>
                            </label>
                            <select
                                id="condition"
                                name="condition"
                                required
                                class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-sm outline-none focus:border-[#315C46] focus:ring-2 focus:ring-[#315C46]/10"
                            >
                                <option value="">Pilih kondisi hewan</option>
                                @foreach (['Sehat', 'Sakit', 'Terluka', 'Kritis', 'Tidak diketahui'] as $condition)
                                    <option value="{{ $condition }}" @selected(old('condition') === $condition)>
                                        {{ $condition }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>

                    <div>
                        <label for="description" class="mb-2 block text-sm font-bold text-[#252A26]">
                            Deskripsi Laporan <span class="text-red-500">*</span>
                        </label>
                        <textarea
                            id="description"
                            name="description"
                            rows="5"
                            required
                            placeholder="Ceritakan kondisi hewan, keadaan sekitar, dan bantuan yang dibutuhkan..."
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-[#315C46] focus:ring-2 focus:ring-[#315C46]/10"
                        >{{ old('description') }}</textarea>
                    </div>

                </div>
            </section>

            {{-- LOKASI --}}
            <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm md:p-8">

                <div class="mb-6">
                    <h2 class="text-lg font-extrabold text-[#252A26]">
                        02. Lokasi Penemuan
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Masukkan lokasi agar relawan dapat menemukan hewan tersebut.
                    </p>
                </div>

                <div class="space-y-5">

                    <div>
                        <label for="location_name" class="mb-2 block text-sm font-bold text-[#252A26]">
                            Nama Lokasi <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="location_name"
                            name="location_name"
                            type="text"
                            value="{{ old('location_name') }}"
                            placeholder="Contoh: Pasar Beringharjo"
                            required
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-[#315C46] focus:ring-2 focus:ring-[#315C46]/10"
                        >
                    </div>

                    <div>
                        <label for="address" class="mb-2 block text-sm font-bold text-[#252A26]">
                            Alamat Lengkap <span class="text-red-500">*</span>
                        </label>
                        <textarea
                            id="address"
                            name="address"
                            rows="3"
                            required
                            placeholder="Nama jalan, nomor, kelurahan, atau patokan lokasi"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-[#315C46] focus:ring-2 focus:ring-[#315C46]/10"
                        >{{ old('address') }}</textarea>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label for="city" class="mb-2 block text-sm font-bold text-[#252A26]">
                                Kota atau Kabupaten <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="city"
                                name="city"
                                type="text"
                                value="{{ old('city') }}"
                                placeholder="Contoh: Kota Yogyakarta"
                                required
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm outline-none focus:border-[#315C46] focus:ring-2 focus:ring-[#315C46]/10"
                            >
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="latitude" class="mb-2 block text-sm font-bold text-[#252A26]">
                                    Latitude
                                </label>
                                <input
                                    id="latitude"
                                    name="latitude"
                                    type="number"
                                    step="any"
                                    value="{{ old('latitude') }}"
                                    placeholder="-7.797"
                                    class="w-full rounded-xl border border-gray-300 px-3 py-3 text-sm outline-none focus:border-[#315C46]"
                                >
                            </div>

                            <div>
                                <label for="longitude" class="mb-2 block text-sm font-bold text-[#252A26]">
                                    Longitude
                                </label>
                                <input
                                    id="longitude"
                                    name="longitude"
                                    type="number"
                                    step="any"
                                    value="{{ old('longitude') }}"
                                    placeholder="110.370"
                                    class="w-full rounded-xl border border-gray-300 px-3 py-3 text-sm outline-none focus:border-[#315C46]"
                                >
                            </div>
                        </div>
                    </div>

                    <p class="text-xs leading-relaxed text-gray-500">
                        Koordinat bersifat opsional untuk saat ini. Jika belum mengetahuinya,
                        kamu dapat mengosongkan kedua kolom tersebut.
                    </p>

                </div>
            </section>

            {{-- FOTO --}}
            <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm md:p-8">

                <div class="mb-6">
                    <h2 class="text-lg font-extrabold text-[#252A26]">
                        03. Foto Hewan
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Unggah foto untuk membantu proses identifikasi.
                    </p>
                </div>

                <label for="photos"
                       class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-[#B9CDBE] bg-[#F8FAF8] px-5 py-10 text-center transition hover:bg-[#EEF5EF]">

                    <span class="text-4xl">📷</span>

                    <span class="mt-3 text-sm font-bold text-[#315C46]">
                        Klik untuk memilih foto
                    </span>

                    <span class="mt-1 text-xs text-gray-500">
                        JPG, JPEG, PNG, atau WEBP. Maksimal 5 foto, 2 MB per foto.
                    </span>

                    <input
                        id="photos"
                        name="photos[]"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        multiple
                        class="hidden"
                    >
                </label>

                <div id="photo-preview" class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-5"></div>

            </section>

            {{-- INFORMASI VERIFIKASI --}}
            <div class="rounded-xl border border-[#D7E6D9] bg-[#EEF5EF] p-5">
                <div class="flex items-start gap-3">
                    <span class="text-xl">ℹ️</span>
                    <div>
                        <h3 class="text-sm font-extrabold text-[#315C46]">
                            Informasi Verifikasi
                        </h3>
                        <p class="mt-1 text-xs leading-relaxed text-gray-600">
                            Setelah dikirim, laporan akan masuk ke tahap menunggu verifikasi.
                            Laporan akan ditampilkan kepada publik setelah dinyatakan terverifikasi
                            oleh tim PetRescue.
                        </p>
                    </div>
                </div>
            </div>

            {{-- TOMBOL --}}
            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('home') }}"
                   class="rounded-full border border-gray-300 px-7 py-3 text-center text-sm font-bold text-gray-600 transition hover:bg-gray-100">
                    Batal
                </a>

                <button
                    type="submit"
                    class="rounded-full bg-[#315C46] px-8 py-3 text-sm font-bold text-white transition hover:bg-[#252A26]"
                >
                    Kirim Laporan →
                </button>
            </div>

        </form>
    </div>
</main>

<script>
document.getElementById('photos').addEventListener('change', function (event) {
    const preview = document.getElementById('photo-preview');
    preview.innerHTML = '';

    const files = Array.from(event.target.files);

    files.slice(0, 5).forEach(function (file) {
        const image = document.createElement('img');
        image.src = URL.createObjectURL(file);
        image.alt = 'Pratinjau foto laporan';
        image.className = 'h-28 w-full rounded-xl border border-gray-200 object-cover';

        preview.appendChild(image);
    });
});
</script>

@endsection
