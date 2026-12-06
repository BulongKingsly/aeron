@php
    // Replace with your official Instagram link when ready
    $instagramUrl = 'https://instagram.com/aeron.shop';
@endphp

<x-layout title="Storefront" :fullBleed="true">
    {{-- Full-Viewport Aesthetic Black 3D Pod Showcase --}}
    @if (count($heroSlides) > 0)
        <section
            id="aeron-showcase"
            class="relative min-h-screen w-full overflow-hidden pt-20 pb-6 text-white flex flex-col justify-between transition-all duration-700"
            style="background: radial-gradient(circle at 50% 42%, {{ $heroSlides[0]['bg_from'] }} 0%, {{ $heroSlides[0]['bg_to'] }} 72%, #000000 100%);"
        >
            @if (session('success') || session('error'))
                <div class="relative z-40 mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8 pt-2">
                    <x-flash-message />
                </div>
            @endif

            {{-- Dynamic Studio Rim Glow Behind the Floating 3D Pod --}}
            <div
                id="showcase-glow"
                class="pointer-events-none absolute left-1/2 top-[44%] h-[420px] w-[420px] -translate-x-1/2 -translate-y-1/2 rounded-full blur-[120px] transition-colors duration-700"
                style="background: {{ $heroSlides[0]['glow'] }};"
            ></div>

            {{-- Center 3D Stage (CSS Grid stack so slides overlap smoothly without clipping) --}}
            <div class="aeron-hero-stage relative z-10 mx-auto flex-1 w-full max-w-7xl px-4 sm:px-6 lg:px-8 grid items-center">
                @foreach ($heroSlides as $index => $slide)
                    @php
                        /** @var \App\Models\Category $slideCategory */
                        $slideCategory = $slide['category'];
                    @endphp
                    <div
                        class="aeron-slide col-start-1 row-start-1 relative flex flex-col items-center justify-between gap-4 py-4"
                        data-slide-index="{{ $index }}"
                        data-active="{{ $index === 0 ? 'true' : 'false' }}"
                        data-bg-from="{{ $slide['bg_from'] }}"
                        data-bg-to="{{ $slide['bg_to'] }}"
                        data-glow="{{ $slide['glow'] }}"
                    >
                        {{-- Giant Kinetic Typography Behind the Floating Pod --}}
                        <div
                            class="aeron-ghost-word pointer-events-none absolute inset-x-0 top-[34%] -translate-y-1/2 text-center font-extrabold uppercase tracking-tighter text-white leading-none whitespace-nowrap"
                            data-parallax-depth="0.45"
                            style="font-family: 'Syne', sans-serif; font-size: clamp(3.5rem, 14vw, 12.5rem);"
                        >
                            {{ $slide['word'] }}
                        </div>

                        {{-- Floating Transparent 3D Pod Cutout --}}
                        <div class="relative z-20 flex items-center justify-center w-full max-w-lg px-6 pt-2" data-parallax-depth="1.2">
                            <div class="aeron-float relative mx-auto h-[230px] sm:h-[290px] lg:h-[340px] w-full flex items-center justify-center">
                                <img
                                    src="{{ $slide['image'] }}"
                                    alt="{{ $slideCategory->name }}"
                                    class="h-full w-auto max-w-full object-contain drop-shadow-[0_32px_40px_rgba(0,0,0,0.85)] select-none"
                                    draggable="false"
                                >
                            </div>
                        </div>

                        {{-- Bottom Narrative + Flavors + CTA --}}
                        <div class="relative z-30 w-full flex flex-col md:flex-row md:items-end justify-between gap-5 px-2 sm:px-0">
                            <div class="max-w-lg space-y-2.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-full border border-white/15 bg-white/10 px-3 py-0.5 text-[11px] font-semibold tracking-widest uppercase backdrop-blur">
                                        {{ $slide['eyebrow'] }}
                                    </span>
                                    <span class="rounded-full border border-white/10 bg-black/40 px-2.5 py-0.5 text-[11px] font-medium text-zinc-300">
                                        {{ $slide['flavors']->count() }} Flavors Available
                                    </span>
                                </div>

                                <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-white" style="font-family: 'Syne', sans-serif;">
                                    {{ $slideCategory->name }}
                                </h1>

                                <p class="text-sm text-zinc-300 leading-relaxed">
                                    {{ $slide['tagline'] }}
                                </p>

                                @if ($slide['flavors']->isNotEmpty())
                                    <div class="flex flex-wrap gap-1.5 pt-0.5">
                                        @foreach ($slide['flavors']->take(5) as $flavor)
                                            <span class="rounded-full border border-white/10 bg-black/40 px-2.5 py-0.5 text-[11px] text-zinc-300">{{ $flavor }}</span>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="pt-1 flex flex-wrap items-center gap-4">
                                    <span class="text-2xl font-extrabold text-white">{{ $slide['price'] }}</span>
                                    <a
                                        href="{{ route('categories.show', $slideCategory) }}"
                                        class="inline-flex items-center gap-1.5 rounded-full bg-white px-5 py-2 text-sm font-bold text-black shadow-lg hover:bg-zinc-200 transition"
                                    >
                                        Explore Flavors &rarr;
                                    </a>
                                    <a
                                        href="{{ route('products.index', ['category' => $slideCategory->slug]) }}"
                                        class="text-xs font-semibold uppercase tracking-wider text-zinc-300 hover:text-white transition"
                                    >
                                        View Stock ({{ $slide['total_stock'] }})
                                    </a>
                                </div>
                            </div>

                            <div class="flex md:flex-col md:items-end justify-between gap-2">
                                <p class="font-mono text-xs tracking-widest uppercase text-zinc-400">
                                    Series {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }} / {{ str_pad((string) count($heroSlides), 2, '0', STR_PAD_LEFT) }}
                                </p>
                                <p class="hidden md:block text-xs text-zinc-500">{{ $slide['specs'] }}</p>
                                <a
                                    href="{{ route('products.index') }}"
                                    class="inline-flex items-center gap-2 text-sm font-bold tracking-wider uppercase text-white hover:text-zinc-300 transition"
                                    style="font-family: 'Syne', sans-serif;"
                                >
                                    All Products &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- Left / Right 3D Carousel Arrows --}}
                <button
                    type="button"
                    id="showcase-prev"
                    aria-label="Previous pod series"
                    class="absolute left-2 sm:left-4 top-[34%] -translate-y-1/2 z-30 inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/15 bg-black/40 text-white backdrop-blur-md hover:bg-white hover:text-black transition cursor-pointer"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                </button>
                <button
                    type="button"
                    id="showcase-next"
                    aria-label="Next pod series"
                    class="absolute right-2 sm:right-4 top-[34%] -translate-y-1/2 z-30 inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/15 bg-black/40 text-white backdrop-blur-md hover:bg-white hover:text-black transition cursor-pointer"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                </button>
            </div>

            {{-- Slide Selector Pills --}}
            <div class="relative z-30 mx-auto mt-6 pb-2 flex flex-wrap items-center justify-center gap-2 px-4">
                @foreach ($heroSlides as $index => $slide)
                    <button
                        type="button"
                        data-slide-dot="{{ $index }}"
                        class="showcase-dot rounded-full px-4 py-1.5 text-xs font-semibold tracking-wider uppercase transition cursor-pointer {{ $index === 0 ? 'bg-white text-black shadow' : 'border border-white/15 bg-black/40 text-zinc-300 hover:bg-white/15 hover:text-white' }}"
                    >
                        {{ $slide['word'] }}
                    </button>
                @endforeach
            </div>
        </section>
    @endif

    {{-- About Aeron Section --}}
    <section id="about" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-24 pb-12">
        <div class="grid gap-10 lg:grid-cols-12 lg:items-center">
            <div class="lg:col-span-6 space-y-5">
                <span class="inline-flex items-center rounded-full border border-zinc-800 bg-zinc-900 px-3.5 py-1 text-xs font-semibold uppercase tracking-widest text-zinc-300">
                    Established October 2026
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white" style="font-family: 'Syne', sans-serif;">
                    Trusted Products. Bold Flavor.
                </h2>
                <p class="text-base text-zinc-300 leading-relaxed">
                    Founded in <strong class="text-white">October 2026</strong>, <strong class="text-white">Aeron</strong> curates signature black-edition pod systems — <span class="text-white">Black Teo Transparent</span>, <span class="text-white">Black Elite Pro</span>, and <span class="text-white">XBLACK CLEAR Refillable v2</span> — all priced transparently at <strong class="text-white">₱325.00</strong>.
                </p>
                <p class="text-sm text-zinc-400 leading-relaxed">
                    Every flavor you see on this storefront is synced directly with our real-time Stock Manager, so you always know which flavors are ready for pickup or delivery before you message us.
                </p>

                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-bold text-black hover:bg-zinc-200 transition">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        Follow @aeron.shop on Instagram
                    </a>
                    <a href="{{ route('products.index') }}" class="rounded-full border border-zinc-700 px-5 py-2.5 text-sm font-semibold text-zinc-200 hover:border-white hover:text-white transition">
                        Browse All Flavors
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-6">
                    <p class="font-mono text-xs uppercase tracking-widest text-zinc-500">01 / Pricing</p>
                    <h3 class="mt-2 text-2xl font-extrabold text-white">₱325 Flat</h3>
                    <p class="mt-1.5 text-sm text-zinc-400">
                        Consistent pricing across Black Teo Transparent, Black Elite Pro, and XBLACK CLEAR v2 pods.
                    </p>
                </div>
                <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-6">
                    <p class="font-mono text-xs uppercase tracking-widest text-zinc-500">02 / Live Stock</p>
                    <h3 class="mt-2 text-2xl font-extrabold text-white">{{ $stats['in_stock'] }} / {{ $stats['products'] }} Ready</h3>
                    <p class="mt-1.5 text-sm text-zinc-400">
                        Every flavor SKU displays real-time inventory tracked directly from our Stock Manager.
                    </p>
                </div>
                <div class="rounded-2xl border border-zinc-800 bg-zinc-950 p-6">
                    <p class="font-mono text-xs uppercase tracking-widest text-zinc-500">03 / Authentic</p>
                    <h3 class="mt-2 text-2xl font-extrabold text-white">{{ $stats['suppliers'] }} Verified Partners</h3>
                    <p class="mt-1.5 text-sm text-zinc-400">
                        Direct wholesale sourcing with full supplier stock-movement audit trails.
                    </p>
                </div>
                <div class="rounded-2xl border border-white/15 bg-zinc-900 p-6">
                    <p class="font-mono text-xs uppercase tracking-widest text-emerald-400">04 / Est. Oct 2026</p>
                    <h3 class="mt-2 text-2xl font-extrabold text-white">{{ $stats['categories'] }} Flagship Lines</h3>
                    <p class="mt-1.5 text-sm text-zinc-300">
                        Curated for dark aesthetic lovers who value clean design and bold flavor profiles.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Public Flavor Catalog Preview --}}
    <section id="catalog" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-8">
        <div class="rounded-3xl border border-zinc-800 bg-zinc-950/90 p-6 sm:p-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div>
                    <p class="font-mono text-xs font-semibold uppercase tracking-widest text-zinc-500">Live Inventory</p>
                    <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight text-white" style="font-family: 'Syne', sans-serif;">
                        @if ($selectedSlug)
                            Filtered Pod Line
                        @elseif ($search !== '')
                            Results for "{{ $search }}"
                        @else
                            Available Flavors
                        @endif
                    </h2>
                </div>

                <form method="GET" action="{{ route('home') }}#catalog" class="flex flex-col sm:flex-row gap-2 w-full lg:w-auto lg:min-w-[360px]">
                    <label for="catalog-search" class="sr-only">Search flavors</label>
                    <input
                        id="catalog-search"
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Search flavor, model, or SKU..."
                        class="flex-1 rounded-full border border-zinc-800 bg-black px-4 py-2 text-sm text-white placeholder-zinc-500 focus:border-white focus:outline-none"
                    >
                    <button type="submit" class="rounded-full bg-white px-5 py-2 text-sm font-bold text-black hover:bg-zinc-200 cursor-pointer transition">
                        Search
                    </button>
                </form>
            </div>

            <div class="mt-5 flex flex-wrap gap-2">
                <a
                    href="{{ route('home') }}#catalog"
                    class="rounded-full px-4 py-1.5 text-xs font-semibold transition {{ ! $selectedSlug ? 'bg-white text-black' : 'border border-zinc-800 bg-black text-zinc-400 hover:border-zinc-600 hover:text-white' }}"
                >
                    All Lines ({{ $stats['products'] }})
                </a>
                @foreach ($categories as $category)
                    <a
                        href="{{ route('home', ['category' => $category->slug]) }}#catalog"
                        class="rounded-full px-4 py-1.5 text-xs font-semibold transition {{ $selectedSlug === $category->slug ? 'bg-white text-black' : 'border border-zinc-800 bg-black text-zinc-400 hover:border-zinc-600 hover:text-white' }}"
                    >
                        {{ $category->name }} ({{ $category->products_count }})
                    </a>
                @endforeach
            </div>

            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($featuredProducts as $product)
                    <x-product-card :product="$product" />
                @empty
                    <div class="sm:col-span-2 lg:col-span-3 rounded-2xl border border-dashed border-zinc-800 p-10 text-center">
                        <p class="font-semibold text-white">No flavors matched your filter.</p>
                        <a href="{{ route('home') }}#catalog" class="mt-3 inline-block rounded-full bg-white px-4 py-2 text-xs font-bold text-black">Reset Filters</a>
                    </div>
                @endforelse
            </div>

            <div class="mt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div>{{ $featuredProducts->links() }}</div>
                <a href="{{ route('products.index') }}" class="text-sm font-semibold text-white hover:text-zinc-300 transition">
                    Open full catalog &rarr;
                </a>
            </div>
        </div>
    </section>

    {{-- Staff Stock Manager CTA --}}
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 mt-14">
        <div class="rounded-3xl border border-zinc-800 bg-gradient-to-br from-zinc-900 via-zinc-950 to-black px-6 py-10 sm:px-10 text-white flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div class="max-w-xl">
                <p class="font-mono text-xs font-semibold uppercase tracking-widest text-zinc-400">Aeron Operations</p>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight" style="font-family: 'Syne', sans-serif;">Stock Manager &amp; Flavor Control</h2>
                <p class="mt-2 text-sm text-zinc-400">
                    Sign in to add new flavors, upload real product photos, adjust live stock counts, and track customer orders.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-full bg-white px-6 py-2.5 text-sm font-bold text-black hover:bg-zinc-200 transition">
                        Open Stock Manager &rarr;
                    </a>
                @else
                    <a href="{{ route('login') }}" class="rounded-full bg-white px-6 py-2.5 text-sm font-bold text-black hover:bg-zinc-200 transition">
                        Sign in to Stock Manager
                    </a>
                    <a href="{{ route('register') }}" class="rounded-full border border-zinc-700 px-6 py-2.5 text-sm font-semibold text-zinc-200 hover:border-white hover:text-white transition">
                        Register Staff
                    </a>
                @endauth
            </div>
        </div>
    </section>

    {{-- Interactive 3D Showcase Script --}}
    <script>
        (() => {
            const section = document.getElementById('aeron-showcase');
            if (!section) return;

            const glow = document.getElementById('showcase-glow');
            const slides = Array.from(section.querySelectorAll('[data-slide-index]'));
            const dots = Array.from(section.querySelectorAll('[data-slide-dot]'));
            const prevBtn = document.getElementById('showcase-prev');
            const nextBtn = document.getElementById('showcase-next');
            let current = 0;
            let timer = null;

            function setSlide(index) {
                current = (index + slides.length) % slides.length;
                const activeSlide = slides[current];
                const bgFrom = activeSlide.dataset.bgFrom;
                const bgTo = activeSlide.dataset.bgTo;
                const glowColor = activeSlide.dataset.glow;

                section.style.background = `radial-gradient(circle at 50% 42%, ${bgFrom} 0%, ${bgTo} 72%, #000000 100%)`;
                if (glow && glowColor) {
                    glow.style.background = glowColor;
                }

                slides.forEach((slide, i) => {
                    slide.dataset.active = i === current ? 'true' : 'false';
                });

                dots.forEach((dot, i) => {
                    if (i === current) {
                        dot.className = 'showcase-dot rounded-full px-4 py-1.5 text-xs font-semibold tracking-wider uppercase transition cursor-pointer bg-white text-black shadow';
                    } else {
                        dot.className = 'showcase-dot rounded-full px-4 py-1.5 text-xs font-semibold tracking-wider uppercase transition cursor-pointer border border-white/15 bg-black/40 text-zinc-300 hover:bg-white/15 hover:text-white';
                    }
                });
            }

            function resetAutoplay() {
                clearInterval(timer);
                timer = setInterval(() => setSlide(current + 1), 6500);
            }

            prevBtn?.addEventListener('click', () => { setSlide(current - 1); resetAutoplay(); });
            nextBtn?.addEventListener('click', () => { setSlide(current + 1); resetAutoplay(); });
            dots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    setSlide(Number(dot.dataset.slideDot));
                    resetAutoplay();
                });
            });

            document.addEventListener('keydown', (e) => {
                if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;
                if (e.key === 'ArrowRight') { setSlide(current + 1); resetAutoplay(); }
                if (e.key === 'ArrowLeft') { setSlide(current - 1); resetAutoplay(); }
            });

            section.addEventListener('mousemove', (e) => {
                const rect = section.getBoundingClientRect();
                const nx = ((e.clientX - rect.left) / rect.width - 0.5) * 2;
                const ny = ((e.clientY - rect.top) / rect.height - 0.5) * 2;
                const activeSlide = slides[current];
                if (!activeSlide) return;

                activeSlide.querySelectorAll('[data-parallax-depth]').forEach((el) => {
                    const depth = parseFloat(el.dataset.parallaxDepth || '1');
                    const tx = (-nx * 18 * depth).toFixed(1);
                    const ty = (-ny * 12 * depth).toFixed(1);
                    const rx = (ny * 6 * depth).toFixed(2);
                    const ry = (-nx * 7 * depth).toFixed(2);
                    el.style.transform = `translate3d(${tx}px, ${ty}px, 0) rotateX(${rx}deg) rotateY(${ry}deg)`;
                });
            });

            section.addEventListener('mouseleave', () => {
                slides.forEach((slide) => {
                    slide.querySelectorAll('[data-parallax-depth]').forEach((el) => {
                        el.style.transform = '';
                    });
                });
            });

            resetAutoplay();
        })();
    </script>
</x-layout>
