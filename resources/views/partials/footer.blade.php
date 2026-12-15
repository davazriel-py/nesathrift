<footer class="mt-auto border-t border-neutral-800 bg-ink text-neutral-400 dark:bg-neutral-950">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:py-14">
        {{-- Bagian Atas: 4 Kolom --}}
        <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr_1fr]">
            {{-- Kolom 1: Brand --}}
            <div class="space-y-4">
                <a href="{{ route('home') }}" class="group inline-flex items-center gap-2.5">
                    <span class="relative grid h-8 w-8 place-items-center bg-tag font-mono text-[11px] font-semibold text-black transition duration-300 group-hover:-rotate-6">
                        <span class="absolute left-1 top-1 h-1.5 w-1.5 rounded-full bg-ink"></span>NT
                    </span>
                    <span class="text-xl font-black uppercase tracking-tight text-white [font-stretch:75%]">
                        Nesa<span class="font-light">Thrift</span>
                    </span>
                </a>
                <p class="max-w-xs text-sm leading-relaxed text-neutral-400">
                    Marketplace barang bekas khusus mahasiswa dan civitas UNESA. Cek barang langsung di kampus, transaksi COD aman tanpa ongkir.
                </p>
            </div>

            {{-- Kolom 2: Jelajahi --}}
            <div>
                <h3 class="font-mono text-xs font-semibold uppercase tracking-[.16em] text-white">
                    Jelajahi
                </h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li>
                        <a href="{{ route('home') }}#katalog" class="transition hover:text-tag">
                            Katalog Barang
                        </a>
                    </li>
                    <li>
                        <a href="{{ auth()->check() ? route('products.create') : route('login') }}" class="transition hover:text-tag">
                            Mulai Jual Barang
                        </a>
                    </li>
                    <li>
                        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="transition hover:text-tag">
                            Dashboard Penjual
                        </a>
                    </li>
                    <li>
                        <a href="{{ auth()->check() ? route('profile.edit') : route('register') }}" class="transition hover:text-tag">
                            {{ auth()->check() ? 'Edit Profil' : 'Daftar Akun' }}
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Kolom 3: Fitur & Layanan --}}
            <div>
                <h3 class="font-mono text-xs font-semibold uppercase tracking-[.16em] text-white">
                    Layanan
                </h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li>Transaksi COD Kampus</li>
                    <li>Boost Produk Lapak</li>
                    <li>Verifikasi Akun UNESA</li>
                    <li>Tanpa Biaya Admin</li>
                </ul>
            </div>

            {{-- Kolom 4: Lokasi & Kontak --}}
            <div>
                <h3 class="font-mono text-xs font-semibold uppercase tracking-[.16em] text-white">
                    Area & Kontak
                </h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li>Kampus UNESA Ketintang</li>
                    <li>Kampus UNESA Lidah Wetan</li>
                    <li>
                        <a href="mailto:halo@nesathrift.my.id" class="transition hover:text-tag">
                            halo@nesathrift.my.id
                        </a>
                    </li>
                    <li class="font-mono text-xs text-neutral-500">
                        Surabaya, Jawa Timur
                    </li>
                </ul>
            </div>
        </div>

        {{-- Bagian Bawah: Garis Pemisah + Copyright & Lokasi --}}
        <div class="mt-12 flex flex-col items-start justify-between gap-4 border-t border-neutral-800 pt-6 font-mono text-xs text-neutral-500 sm:flex-row sm:items-center">
            <p>&copy; {{ date('Y') }} NesaThrift. Hak cipta dilindungi.</p>

            <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                <span>Surabaya, Indonesia</span>
                <a href="{{ route('home') }}#katalog" class="transition hover:text-white">Katalog</a>
                <a href="{{ auth()->check() ? route('profile.edit') : route('login') }}" class="transition hover:text-white">
                    {{ auth()->check() ? 'Akun Saya' : 'Masuk' }}
                </a>
            </div>
        </div>
    </div>
</footer>