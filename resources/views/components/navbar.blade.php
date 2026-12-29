
<nav class="w-full border-b border-gray-100 bg-white">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">

        <a href="{{ url('/beranda') }}"
           class="flex items-center gap-2 text-xl font-extrabold">
            <span class="text-2xl text-[#315C46]">🐾</span>
            PetRescue
        </a>

        <div class="hidden items-center gap-8 text-sm font-medium md:flex">
            <a href="{{ url('/beranda') }}">Beranda</a>
            <a href="{{ url('/peta-laporan') }}">Peta Laporan</a>
            <a href="{{ url('/tentang-kami') }}">Tentang Kami</a>
            <a href="{{ url('/cara-kerja') }}">Cara Kerja</a>
            <a href="{{ url('/login') }}">Masuk</a>
        </div>

        <div>
            <a href="{{ url('/login') }}"
               class="rounded-full border border-gray-300 px-6 py-2 text-sm font-semibold">
                Masuk
            </a>
        </div>

    </div>
</nav>
