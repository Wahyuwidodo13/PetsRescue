
<footer class="bg-[#252A26] text-white">
    <div class="mx-auto max-w-6xl px-6 py-10">

        <div class="flex flex-col items-center justify-between gap-6 md:flex-row">

            <div>
                <h2 class="text-xl font-extrabold">🐾 PetRescue</h2>
                <p class="mt-1 text-xs text-gray-300">
                    Selamatkan. Peduli. Bersama.
                </p>
            </div>

            <div class="flex flex-wrap justify-center gap-6 text-sm">
                <a href="{{ url('/beranda') }}">Beranda</a>
                <a href="{{ url('/tentang-kami') }}">Tentang Kami</a>
                <a href="{{ url('/cara-kerja') }}">Cara Kerja</a>
                <a href="#">FAQ</a>
                <a href="#">Kontak</a>
            </div>

        </div>

        <div class="mt-8 flex flex-col justify-between gap-3 border-t border-white/20 pt-5 text-xs text-gray-300 md:flex-row">
            <p>© {{ date('Y') }} PetRescue. Semua hak dilindungi.</p>
            <p>Dukung penyelamatan hewan untuk masa depan yang lebih baik. ♥</p>
        </div>

    </div>
</footer>
