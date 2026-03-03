@extends('layouts.app')

@section('title', 'Shop — Lumière')

@section('content')

{{-- Page Header --}}
<section class="bg-gray-50 border-b border-gray-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs text-gray-400 mb-2">
                    <a href="{{ route('home') }}" class="hover:text-gray-600">Home</a>
                    <span>/</span>
                    <span class="text-gray-600">Shop</span>
                </nav>
                <h1 class="text-3xl font-serif font-bold text-gray-900">All Products</h1>
                <p class="text-gray-500 text-sm mt-1">{{ $products->count() }} products</p>
            </div>
            <div class="flex items-center gap-3">
                <select class="text-sm border border-gray-200 rounded-lg px-3 py-2 text-gray-600 focus:outline-none focus:border-brand-400 bg-white">
                    <option>Sort by: Featured</option>
                    <option>Price: Low to High</option>
                    <option>Price: High to Low</option>
                    <option>Newest First</option>
                    <option>Best Rated</option>
                </select>
            </div>
        </div>
    </div>
</section>

{{-- Shop Grid --}}
<section class="py-14 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </div>
</section>

@endsection
