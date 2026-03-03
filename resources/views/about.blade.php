@extends('layouts.app')

@section('title', 'About — Lumière')

@section('content')

{{-- Hero --}}
<section class="relative bg-gray-950 text-white py-32 overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1400&h=600&fit=crop"
             alt="" class="w-full h-full object-cover opacity-30">
    </div>
    <div class="relative max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="text-brand-400 text-sm font-semibold tracking-widest uppercase">Our Story</span>
        <h1 class="text-4xl sm:text-5xl font-serif font-bold mt-3 mb-5">Crafted with Intention</h1>
        <p class="text-gray-300 text-lg leading-relaxed">We believe everyday objects should spark joy. Lumière was built on the idea that beautiful, functional products can transform the ordinary into the extraordinary.</p>
    </div>
</section>

{{-- Values --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            @foreach([
                ['🎨', 'Design-Led',     'Every product is chosen for its aesthetic merit and thoughtful functionality. We collaborate with independent designers worldwide.'],
                ['🌱', 'Sustainable',    'We prioritise brands that use responsibly sourced materials, minimal packaging, and ethical manufacturing processes.'],
                ['🤝', 'Community-First','Our customers are partners. Every piece of feedback shapes our future curation and the brands we choose to partner with.'],
            ] as [$icon, $title, $desc])
            <div class="text-center">
                <div class="text-4xl mb-4">{{ $icon }}</div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $title }}</h3>
                <p class="text-gray-500 text-sm leading-relaxed">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
