<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bubu Bakery - Katalog</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-[#FAF6F0] text-[#3D2314] font-sans selection:bg-[#5C3A21] selection:text-white">

    <!-- Header / Navbar -->
    <header class="sticky top-0 z-50 flex justify-between items-center px-8 py-6 bg-[#FAF6F0]/90 backdrop-blur-md border-b border-[#EEDFC5]">
        <a href="{{ route('katalog') }}" class="text-xl font-black tracking-widest uppercase flex items-center gap-2">
            <span class="text-[#5C3A21]"></span> BUBU BAKERY
        </a>
        <nav class="flex items-center gap-8">
            <a href="#tentang" class="text-xs font-bold uppercase tracking-widest text-[#5C3A21] hover:text-black transition">Beranda</a>
            <a href="#katalog" class="text-xs font-bold uppercase tracking-widest text-[#5C3A21] hover:text-black transition">Katalog</a>
            <a href="{{ route('login') }}" class="bg-[#5C3A21] text-white px-6 py-2.5 text-xs font-bold uppercase tracking-widest rounded-full hover:bg-[#3D2314] transition shadow-xs">Login</a>
        </nav>
    </header>

    <!-- Section Penjelasan Tentang Bubu Bakery -->
    <section id="tentang" class="px-8 min-h-[75vh] flex items-center max-w-5xl mx-auto my-12">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center w-full">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-[#8C6D53] mb-2 block">Tentang Kami</span>
                <h3 class="text-2xl md:text-3xl font-black uppercase tracking-tight mb-6 text-[#3D2314]">Apa itu Bubu Bakery?</h3>
                <p class="text-[#6B4F3B] text-sm md:text-base leading-relaxed mb-4">
                    <strong>Bubu Bakery</strong> adalah sistem toko roti modern yang menyediakan berbagai macam produk artisan mulai dari roti manis, pastry renyah, hingga kue lezat. 
                </p>
                <p class="text-[#6B4F3B] text-sm md:text-base leading-relaxed">
                    Halaman ini dikhususkan bagi pengunjung untuk melihat daftar menu dan ketersediaan produk secara transparan, segar langsung dari oven kami.
                </p>
            </div>
            <!-- Bagian Gambar Logo -->
            <div class="p-8 flex items-center justify-center">
                <img src="{{ asset('img/logo.png') }}" alt="Logo Bubu Bakery" class="max-h-64 object-contain drop-shadow-sm">
            </div>
        </div>
    </section>

    <!-- Grid Katalog Produk -->
    <main id="katalog" class="px-8 py-16 max-w-7xl mx-auto border-t border-[#EEDFC5]">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4 mb-10">
            <div>
                <h3 class="text-2xl font-black uppercase tracking-tight mt-1 text-[#3D2314]">Koleksi Menu Pilihan</h3>
            </div>
            
            <!-- Form Search -->
            <form action="{{ route('katalog') }}#katalog" method="GET" class="flex items-center gap-2 w-full md:w-auto">
                <div class="relative w-full md:w-72">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama menu..." 
                        class="w-full bg-white border border-[#EEDFC5] px-4 py-2.5 text-xs rounded-xl focus:outline-none focus:border-[#5C3A21] text-[#3D2314] placeholder-[#8C6D53]">
                </div>
                <button type="submit" class="bg-[#5C3A21] text-white px-5 py-2.5 text-xs font-bold uppercase tracking-widest rounded-xl hover:bg-[#3D2314] transition shrink-0">
                    Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('katalog') }}#katalog" class="bg-[#EEDFC5] text-[#5C3A21] px-4 py-2.5 text-xs font-bold uppercase tracking-widest rounded-xl hover:bg-[#d8c3a1] transition shrink-0">
                        Reset
                    </a>
                @endif
            </form>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($products as $product)
                <div class="group flex flex-col bg-white p-4 rounded-2xl border border-[#EEDFC5] shadow-2xs hover:shadow-md transition">
                    <div class="bg-[#FAF6F0] aspect-square mb-4 overflow-hidden rounded-xl flex items-center justify-center relative">
                        @if($product->foto)
                            <img src="{{ asset('storage/' . $product->foto) }}" alt="{{ $product->nama }}" class="object-cover w-full h-full group-hover:scale-105 transition duration-500">
                        @else
                            <span class="text-[#8C6D53] text-xs uppercase tracking-widest">[No Image]</span>
                        @endif
                        <div class="absolute top-3 right-3 bg-white/90 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider text-[#5C3A21] shadow-2xs">
                            Stok: {{ $product->stok }}
                        </div>
                    </div>
                    
                    <h4 class="font-bold text-sm tracking-wide text-[#3D2314] mb-1">{{ $product->nama }}</h4>
                    
                    @if($product->bahan)
                        <p class="text-[11px] text-[#8C6D53] mt-0.5 line-clamp-2">
                            <strong class="text-[#5C3A21]">Bahan:</strong> {{ $product->bahan }}
                        </p>
                    @endif

                    @if($product->selai)
                        <p class="text-[11px] text-[#8C6D53] mt-0.5 line-clamp-2">
                            <strong class="text-[#5C3A21]">Filling:</strong> {{ $product->selai }}
                        </p>
                    @endif
                    
                    @if($product->deskripsi)
                        <p class="text-[11px] text-[#6B4F3B] mt-1 line-clamp-2 italic">
                            "{{ $product->deskripsi }}"
                        </p>
                    @endif

                    <div class="mt-auto pt-3">
                        <p class="text-[#5C3A21] font-extrabold text-sm">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</p>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-16 text-center bg-white rounded-2xl border border-[#EEDFC5]">
                    <p class="text-[#8C6D53] text-xs uppercase tracking-widest">
                        @if(request('search'))
                            Menu "{{ request('search') }}" tidak ditemukan.
                        @else
                            Belum ada produk yang ditambahkan oleh admin.
                        @endif
                    </p>
                </div>
            @endforelse
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-[#3D2314] text-[#FAF6F0] px-8 py-16 mt-20">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-12 mb-12 items-start">
            <!-- Kolom 1: Tentang -->
            <div>
                <h3 class="text-lg font-black tracking-widest uppercase mb-4 text-white">BUBU BAKERY</h3>
                <p class="text-[#D3C5B4] text-xs leading-relaxed max-w-sm">
                    Pusat roti dan kue segar berkualitas tinggi. Sistem POS & Katalog Produk resmi Bubu Bakery.
                </p>
            </div>

            <div>
                <h4 class="text-xs font-bold uppercase tracking-widest text-[#D3C5B4] mb-4">Kontak & Alamat</h4>
                <ul class="space-y-2.5 text-xs text-[#D3C5B4]">
                    <li class="flex items-start gap-2">
                        <span class="text-amber-400 font-bold">📍</span>
                        <span>Jl. Pelang No. 123, Kota Tasikmalaya</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="text-amber-400 font-bold">📞</span>
                        <span>+62 812-3456-7890 (Admin / WhatsApp)</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="text-amber-400 font-bold">✉️</span>
                        <span>info@bububakery.com</span>
                    </li>
                </ul>
            </div>

            <div>
                <h4 class="text-xs font-bold uppercase tracking-widest text-[#D3C5B4] mb-4">Navigasi</h4>
                <ul class="space-y-2 text-xs text-[#D3C5B4]">
                    <li><a href="#katalog" class="hover:text-white transition">Katalog Produk</a></li>
                    <li><a href="#tentang" class="hover:text-white transition">Tentang Bubu Bakery</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white transition">Login Staf</a></li>
                </ul>
            </div>
        </div>

        <div class="max-w-7xl mx-auto pt-8 border-t border-[#5C3A21] flex flex-col md:flex-row justify-between items-center text-xs text-[#B59F89] gap-4">
            <p>&copy; 2026 Bubu Bakery. All Rights Reserved.</p>
            <p>Ujian Kompetensi Keahlian (UKK) PPLG</p>
        </div>
    </footer>

</body>
</html>