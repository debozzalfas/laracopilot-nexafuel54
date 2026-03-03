@extends('layouts.app')

@section('title', 'Lumière — Modern Shop')

@section('content')

{{-- ═══════════════════════════════════════════
     HERO SECTION
     ═══════════════════════════════════════════ --}}
<section class="relative min-h-[90vh] flex items-center overflow-hidden bg-gray-950">

    {{-- Background Image with overlay --}}
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?w=1600&h=900&fit=crop"
             alt="Hero background"
             class="w-full h-full object-cover opacity-40">
        <div class="absolute inset-0 bg-gradient-to-r from-gray-950 via-gray-950/80 to-transparent"></div>
    </div>

    {{-- Decorative circles --}}
    <div class="absolute top-20 right-1/4 w-72 h-72 bg-brand-500/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-20 right-1/3 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl"></div>

    {{-- Hero Content --}}
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="max-w-xl">
            <span class="inline-block text-brand-400 text-sm font-semibold tracking-[0.2em] uppercase mb-5">
                New Collection 2025
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-serif font-bold text-white leading-tight mb-6">
                Elevate Your
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-300 to-brand-500"> Everyday</span>
            </h1>
            <p class="text-gray-300 text-lg leading-relaxed mb-8">
                Discover our curated collection of premium lifestyle products. Designed for those who appreciate quality, craftsmanship, and timeless style.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('shop') }}"
                   class="inline-flex items-center gap-2 bg-brand-500 hover:bg-brand-600 text-white font-semibold px-8 py-4 rounded-xl transition-all duration-200 hover:shadow-lg hover:shadow-brand-500/25 hover:-translate-y-0.5">
                    Shop Now
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('about') }}"
                   class="inline-flex items-center gap-2 border border-white/30 hover:border-white/60 text-white font-semibold px-8 py-4 rounded-xl transition-all duration-200 hover:bg-white/10 backdrop-blur-sm">
                    Our Story
                </a>
            </div>

            {{-- Trust badges --}}
            <div class="mt-12 flex flex-wrap gap-6">
                @foreach([
                    ['🚚', 'Free Shipping',    'Orders over $75'],
                    ['🔄', 'Easy Returns',     '30-day guarantee'],
                    ['🔒', 'Secure Payment',   'SSL encrypted'],
                ] as [$icon, $title, $sub])
                <div class="flex items-center gap-2.5">
                    <span class="text-xl">{{ $icon }}</span>
                    <div>
                        <div class="text-white text-xs font-semibold">{{ $title }}</div>
                        <div class="text-gray-400 text-xs">{{ $sub }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-gray-400">
        <span class="text-xs tracking-widest uppercase">Scroll</span>
        <div class="w-px h-10 bg-gradient-to-b from-gray-400 to-transparent"></div>
    </div>
</section>

{{-- ═══════════════════════════════════════════
     CATEGORY STRIPS
     ═══════════════════════════════════════════ --}}
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach([
                ['Accessories', 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=300&h=200&fit=crop', 'from-amber-400/80'],
                ['Apparel',     'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?w=300&h=200&fit=crop', 'from-rose-400/80'],
                ['Home & Living','https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=300&h=200&fit=crop', 'from-teal-400/80'],
                ['Tech',        'https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=300&h=200&fit=crop', 'from-indigo-400/80'],
            ] as [$cat, $img, $grad])
            <a href="{{ route('shop') }}" class="group relative rounded-2xl overflow-hidden aspect-[4/3] cursor-pointer">
                <img src="{{ $img }}" alt="{{ $cat }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t {{ $grad }} to-transparent opacity-70"></div>
                <div class="absolute inset-0 flex items-end p-4">
                    <span class="text-white font-bold text-sm sm:text-base drop-shadow">{{ $cat }}</span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════
     FEATURED PRODUCTS
     ═══════════════════════════════════════════ --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section Header --}}
        <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between gap-4 mb-12">
            <div>
                <span class="text-brand-500 text-sm font-semibold tracking-widest uppercase">Handpicked</span>
                <h2 class="text-3xl sm:text-4xl font-serif font-bold text-gray-900 mt-1">Featured Products</h2>
            </div>
            <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-gray-600 hover:text-brand-600 transition-colors duration-200 group">
                View All Products
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>

        {{-- Product Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featured as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════
     PROMO BANNER
     ═══════════════════════════════════════════ --}}
<section class="py-20 bg-gray-900 overflow-hidden relative">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=1400&h=500&fit=crop"
             alt="Promo" class="w-full h-full object-cover opacity-20">
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block bg-brand-500/20 text-brand-300 text-sm font-bold tracking-widest uppercase px-4 py-1.5 rounded-full mb-5">Limited Time</span>
        <h2 class="text-3xl sm:text-5xl font-serif font-bold text-white mb-4">Up to 40% Off Sale Items</h2>
        <p class="text-gray-300 text-lg mb-8 max-w-xl mx-auto">Explore our curated sale collection. Premium quality at unbeatable prices — for a limited time only.</p>
        <a href="{{ route('shop') }}"
           class="inline-flex items-center gap-2 bg-brand-500 hover:bg-brand-600 text-white font-bold px-10 py-4 rounded-xl text-sm uppercase tracking-wider transition-all duration-200 hover:shadow-xl hover:shadow-brand-500/30 hover:-translate-y-0.5">
            Shop the Sale
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
    </div>
</section>

{{-- ═══════════════════════════════════════════
     ALL PRODUCTS
     ═══════════════════════════════════════════ --}}
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-12">
            <span class="text-brand-500 text-sm font-semibold tracking-widest uppercase">Collection</span>
            <h2 class="text-3xl sm:text-4xl font-serif font-bold text-gray-900 mt-1">All Products</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════
     TESTIMONIALS
     ═══════════════════════════════════════════ --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-12">
            <span class="text-brand-500 text-sm font-semibold tracking-widest uppercase">Reviews</span>
            <h2 class="text-3xl sm:text-4xl font-serif font-bold text-gray-900 mt-1">What Our Customers Say</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach([
                ['Emma R.',  'Absolute game changer! The quality of every piece I\'ve ordered has been outstanding. Fast shipping and beautiful packaging too.', 5, 'Verified Buyer'],
                ['Marcus T.','I was skeptical ordering online, but Lumière exceeded every expectation. The ceramic mug set is now my favourite thing in my kitchen.', 5, 'Repeat Customer'],
                ['Sophia L.','Gorgeous products and exceptional customer service. I had a question about sizing and they responded within the hour. Will shop again!', 5, 'VIP Member'],
            ] as [$name, $review, $stars, $badge])
            <div class="bg-gray-50 rounded-2xl p-7 border border-gray-100">
                <div class="flex gap-0.5 mb-4">
                    @for($i = 0; $i < $stars; $i++)
                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    @endfor
                </div>
                <p class="text-gray-600 text-sm leading-relaxed mb-5">&ldquo;{{ $review }}&rdquo;</p>
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-brand-300 to-brand-600 flex items-center justify-center text-white font-bold text-sm">
                        {{ substr($name, 0, 1) }}
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-gray-900">{{ $name }}</div>
                        <div class="text-xs text-gray-400">{{ $badge }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
