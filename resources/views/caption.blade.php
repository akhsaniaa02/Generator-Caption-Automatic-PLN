<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Caption Generator PLN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, "Noto Sans", "Apple Color Emoji", "Segoe UI Emoji"; }
    </style>
</head>
<body class="bg-gray-100 text-gray-900">
<header class="bg-white border-b sticky top-0 z-40 backdrop-blur supports-[backdrop-filter]:bg-white/80">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            @if (file_exists(public_path('assets/Logo_PLN.png')))
                <img src="{{ asset('assets/Logo_PLN.png') }}" alt="PLN" class="w-10 h-10 object-contain" />
            @else
                <span class="bg-pink-600 text-white rounded w-10 h-10 flex items-center justify-center text-sm">PLN</span>
            @endif
            <span class="font-semibold">PLN Smart Caption Generator</span>
        </div>
        <nav class="hidden md:flex items-center gap-6 text-sm" x-data="activeNav()" x-init="init()">
            <a href="#hero" x-bind:class="linkClass('hero')">Home</a>
            <a href="#about" x-bind:class="linkClass('about')">Tentang</a>
            <a href="#steps" x-bind:class="linkClass('steps')">Cara Kerja</a>
            <a href="#mvp" x-bind:class="linkClass('mvp')">Generator</a>
        </nav>
    </div>
</header>

<!-- Hero Section -->
<section id="hero" class="bg-gradient-to-br from-pink-100 to-pink-200 text-gray-900">
    <div class="max-w-6xl mx-auto px-4 py-16 md:py-20">
        <div class="max-w-3xl">
            <h1 class="text-3xl md:text-4xl font-bold mb-3 leading-tight">Buat Caption Sosial Media yang Tepat, Cepat, dan Konsisten</h1>
            <p class="text-gray-700">Platform AI internal untuk membantu tim membuat caption Instagram yang selaras dengan tujuan komunikasi PLN UID Aceh. Clean, minimalis, dan mudah digunakan.</p>
            <div class="mt-6 flex items-center gap-3">
                <a href="#mvp" class="inline-block bg-pink-700 text-white font-semibold px-5 py-2 rounded hover:bg-pink-800 border border-pink-700">Mulai Gunakan</a>
            </div>
        </div>
    </div>
    </section>

<!-- About Section -->
<section id="about" class="bg-white border-t border-b">
    <div class="max-w-6xl mx-auto px-4 py-12 grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-4">
            <h2 class="text-xl font-semibold">Tentang Aplikasi</h2>
            <p class="text-sm text-gray-600 mt-2">Fokus pada produktivitas tanpa distraksi. Tidak ada upload gambar, hanya parameter inti yang diperlukan untuk menghasilkan caption yang rapi dan siap pakai.</p>
        </div>
        <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
            <div class="p-4 border rounded">
                <div class="text-sm font-semibold mb-1">Cepat</div>
                <p class="text-sm text-gray-600">Hasilkan caption dalam hitungan detik.</p>
            </div>
            <div class="p-4 border rounded">
                <div class="text-sm font-semibold mb-1">Konsisten</div>
                <p class="text-sm text-gray-600">Selaras dengan tujuan komunikasi dan audiens.</p>
            </div>
            <div class="p-4 border rounded">
                <div class="text-sm font-semibold mb-1">Minimalis</div>
                <p class="text-sm text-gray-600">Solid colors, tanpa efek berlebihan.</p>
            </div>
        </div>
    </div>
</section>

<!-- Steps Section -->
<section id="steps" class="relative bg-pink-50">
    <div class="pointer-events-none select-none hidden md:block absolute inset-y-0 right-0 w-1/3 flex items-center justify-center">
        <span class="opacity-10">
            <svg class="w-44 h-44 text-pink-700" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M13 2L3 14h7v8l11-14h-8l0-6z"/>
            </svg>
        </span>
    </div>
    <div class="max-w-6xl mx-auto px-4 py-12 relative">
        <h2 class="text-xl font-semibold mb-6 text-pink-800">Cara Kerja</h2>
        <ol class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <li class="p-5 bg-white border border-pink-100 rounded hover:border-pink-200 transition">
                <div class="flex items-start gap-3">
                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-pink-100 text-pink-700 text-sm font-semibold">1</span>
                    <div>
                        <div class="text-sm font-semibold mb-1 text-gray-900">Isi Parameter</div>
                        <p class="text-sm text-gray-600">Masukkan topik, tujuan, audiens, usia, dan gaya bahasa.</p>
                    </div>
                </div>
            </li>
            <li class="p-5 bg-white border border-pink-100 rounded hover:border-pink-200 transition">
                <div class="flex items-start gap-3">
                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-pink-100 text-pink-700 text-sm font-semibold">2</span>
                    <div>
                        <div class="text-sm font-semibold mb-1 text-gray-900">Generate</div>
                        <p class="text-sm text-gray-600">AI menyusun caption ringkas dan konsisten.</p>
                    </div>
                </div>
            </li>
            <li class="p-5 bg-white border border-pink-100 rounded hover:border-pink-200 transition">
                <div class="flex items-start gap-3">
                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-pink-100 text-pink-700 text-sm font-semibold">3</span>
                    <div>
                        <div class="text-sm font-semibold mb-1 text-gray-900">Salin & Publikasikan</div>
                        <p class="text-sm text-gray-600">Salin hasil dan gunakan pada kanal resmi.</p>
                    </div>
                </div>
            </li>
        </ol>
    </div>
</section>

<!-- MVP: Form Utama -->
<main id="mvp" class="max-w-6xl mx-auto px-4 py-12 grid grid-cols-1 lg:grid-cols-12 gap-8">
    <section aria-labelledby="form-title" class="bg-white border rounded lg:col-span-7 xl:col-span-8">
        <div class="px-5 py-4 border-b">
            <h2 id="form-title" class="text-lg font-semibold">Generator Caption</h2>
        </div>
        <div class="p-5">
            <form action="{{ route('generate.caption') }}" method="POST" class="space-y-4" x-data="captionForm()" x-init="init()">
                @csrf
                <div>
                    <div class="flex items-center justify-between">
                        <label class="block text-sm font-medium mb-1">Tentang Apa Konten Ini?</label>
                        <span class="text-xs text-gray-500" x-text="`${charCount}/280`"></span>
                    </div>
                    <textarea name="konten" x-model="konten" x-on:input="updateCount" maxlength="280" class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-600/30" rows="4" placeholder="Contoh: Sosialisasi hemat energi..." required></textarea>
                    <p class="mt-1 text-xs text-gray-500">Maks. 280 karakter agar tetap ringkas.</p>
                    @error('konten')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Tujuan Konten</label>
                        <select name="tujuan" class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-pink-600/30" required>
                            <option value="">Pilih tujuan...</option>
                            <option value="Edukasi">Edukasi</option>
                            <option value="Informasi">Informasi</option>
                            <option value="Promosi">Promosi</option>
                            <option value="Engagement">Engagement</option>
                        </select>
                        @error('tujuan')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Rentang Usia Target</label>
                        <select name="usia" class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-pink-600/30" required>
                            <option value="">Pilih rentang...</option>
                            <option value="17-25">17-25 tahun</option>
                            <option value="26-40">26-40 tahun</option>
                            <option value="41-60">41-60 tahun</option>
                            <option value="60+">60 tahun ke atas</option>
                        </select>
                        @error('usia')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Untuk Siapa Konten Ini?</label>
                        <select name="audien" class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-pink-600/30" required>
                            <option value="">Pilih audience...</option>
                            <option value="Masyarakat umum">Masyarakat umum</option>
                            <option value="Mahasiswa">Mahasiswa</option>
                            <option value="Pelajar">Pelajar</option>
                            <option value="Pelanggan PLN">Pelanggan PLN</option>
                        </select>
                        @error('audien')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Gaya Bahasa</label>
                        <select name="gaya" class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-pink-600/30" required>
                            <option value="Formal">Formal</option>
                            <option value="Semi-Formal">Semi-Formal</option>
                            <option value="Santai">Santai</option>
                            <option value="Lucu">Lucu</option>
                        </select>
                        @error('gaya')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <button type="submit" class="w-full bg-pink-700 text-white py-2 rounded font-semibold hover:bg-pink-800 disabled:opacity-60" x-bind:disabled="isSubmitting">
                    <span x-show="!isSubmitting">Generate Caption</span>
                    <span x-show="isSubmitting">Memproses...</span>
                </button>
            </form>
        </div>
        <div class="px-5 pb-5">
            <div class="bg-white border rounded">
                <div class="px-5 py-3 border-b">
                    <h2 class="text-lg font-semibold">Hasil Caption</h2>
                </div>
                <div class="p-5">
                    <div class="p-3 bg-gray-50 border rounded text-gray-800 min-h-[120px] relative">
                        <button type="button" class="absolute right-2 top-2 text-xs px-2 py-1 border rounded bg-white hover:bg-gray-50"
                            x-data
                            x-on:click="navigator.clipboard.writeText($refs.captionOut2.innerText)">Salin</button>
                        <div x-ref="captionOut2">
                            @isset($caption)
                                {{ $caption }}
                            @else
                                <span class="text-gray-400">Caption yang dihasilkan AI akan muncul di sini.</span>
                            @endisset
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section aria-labelledby="hasil-title" class="space-y-6 lg:col-span-5 xl:col-span-4 lg:sticky lg:top-20 self-start">
        <div class="bg-white border rounded">
            <div class="px-5 py-3 border-b">
                <h3 class="text-base font-semibold">Riwayat Caption</h3>
            </div>
            <div class="p-5">
                <ul class="space-y-3 text-sm">
                    @forelse($riwayat ?? [] as $item)
                        @php
                            $ctx = [];
                            try { $ctx = json_decode($item->input ?? '{}', true) ?: []; } catch (\Throwable $e) { $ctx = []; }
                            $judul = $ctx['konten'] ?? null;
                            if (!$judul && isset($ctx['tujuan'])) { $judul = 'Konten ' . $ctx['tujuan']; }
                            if ($judul) { $judul = \Illuminate\Support\Str::limit($judul, 60); }
                        @endphp
                        <li class="bg-gray-50 border rounded" x-data="{open:false}">
                            <button type="button" class="w-full text-left px-3 py-2 flex items-center justify-between gap-3" x-on:click="open = !open">
                                <span class="text-gray-900 font-semibold">{{ $judul ?? 'Riwayat' }}</span>
                                <svg x-bind:class="open ? 'rotate-180' : ''" class="w-4 h-4 text-gray-500 transition-transform" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.115l3.71-3.885a.75.75 0 011.08 1.04l-4.24 4.44a.75.75 0 01-1.08 0L5.21 8.27a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                            </button>
                            <div class="px-3 pb-3" x-show="open" x-collapse>
                                <div class="text-gray-700 border-t pt-2">{{ $item->output }}</div>
                            </div>
                        </li>
                    @empty
                        <li class="text-gray-400">Belum ada riwayat caption.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </section>
</main>

<footer class="border-t bg-white">
    <div class="max-w-6xl mx-auto px-4 py-6 text-sm text-gray-600">
        <!-- © {{ date('Y') }} PLN UID Aceh. Semua hak dilindungi. -->
    </div>
</footer>

<!-- Minimal Alpine.js for interactive helpers -->
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
    function captionForm() {
        return {
            konten: '',
            charCount: 0,
            isSubmitting: false,
            init() {
                this.updateCount();
                this.$el.addEventListener('submit', () => { this.isSubmitting = true; });
            },
            updateCount() {
                this.charCount = (this.konten || '').length;
            }
        }
    }

    // Active nav highlighting & smooth scroll
    function activeNav() {
        return {
            current: 'hero',
            init() {
                const sections = ['hero','about','steps','mvp'];
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(e => { if (e.isIntersecting) this.current = e.target.id; });
                }, { rootMargin: '-40% 0px -55% 0px', threshold: 0 });
                sections.forEach(id => { const el = document.getElementById(id); if (el) observer.observe(el); });
                document.querySelectorAll('a[href^="#"]').forEach(a => {
                    a.addEventListener('click', (ev) => {
                        const href = a.getAttribute('href');
                        if (!href || href === '#') return;
                        const target = document.querySelector(href);
                        if (target) { ev.preventDefault(); target.scrollIntoView({behavior:'smooth'}); }
                    });
                });
                // Back to top button (pink theme)
                let btn = document.getElementById('backToTop');
                if (!btn) {
                    btn = document.createElement('button');
                    btn.id = 'backToTop';
                    btn.className = 'fixed bottom-6 right-6 hidden bg-pink-700 hover:bg-pink-800 text-white text-sm px-3 py-2 rounded';
                    btn.textContent = 'Kembali ke atas';
                    document.body.appendChild(btn);
                }
                window.addEventListener('scroll', () => {
                    if (window.scrollY > 600) { btn.classList.remove('hidden'); } else { btn.classList.add('hidden'); }
                });
                btn.addEventListener('click', () => window.scrollTo({top:0, behavior:'smooth'}));
            },
            linkClass(id) {
                return this.current === id ? 'text-pink-700 font-semibold' : 'hover:text-pink-700';
            }
        }
    }
</script>
</body>
</html>
