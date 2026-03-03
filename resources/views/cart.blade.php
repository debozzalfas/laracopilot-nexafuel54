@extends('layouts.app')

@section('title', 'Cart — Lumière')

@section('content')
<section class="py-16 min-h-[60vh] bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <nav class="flex items-center gap-2 text-xs text-gray-400 mb-4">
            <a href="{{ route('home') }}" class="hover:text-gray-600">Home</a>
            <span>/</span>
            <span class="text-gray-600">Cart</span>
        </nav>
        <h1 class="text-3xl font-serif font-bold text-gray-900 mb-8">Your Cart</h1>

        @if(count($cartItems) === 0)
        <div class="text-center py-24 bg-white rounded-2xl border border-gray-100">
            <svg class="w-14 h-14 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            <p class="text-gray-400 text-lg font-medium mb-6">Your cart is empty</p>
            <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 bg-brand-500 hover:bg-brand-600 text-white font-semibold px-8 py-3.5 rounded-xl transition-all duration-200">
                Continue Shopping
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
        @else
        <div class="flex flex-col lg:flex-row gap-8">

            {{-- Cart Items --}}
            <div class="flex-1 space-y-4">
                @foreach($cartItems as $id => $item)
                <div class="bg-white rounded-2xl border border-gray-100 p-5 flex items-center gap-5">
                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-20 h-20 rounded-xl object-cover bg-gray-100 flex-shrink-0">
                    <div class="flex-1 min-w-0">
                        <h3 class="font-semibold text-gray-900 truncate">{{ $item['name'] }}</h3>
                        <p class="text-brand-600 font-bold mt-1">${{ number_format($item['price'], 2) }}</p>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <div class="flex items-center border border-gray-200 rounded-lg overflow-hidden">
                            <button class="px-3 py-1.5 text-gray-500 hover:bg-gray-50 text-sm">−</button>
                            <span class="px-3 py-1.5 text-sm font-medium border-x border-gray-200">{{ $item['qty'] }}</span>
                            <button class="px-3 py-1.5 text-gray-500 hover:bg-gray-50 text-sm">+</button>
                        </div>
                        <span class="text-sm font-bold text-gray-900 w-16 text-right">${{ number_format($item['price'] * $item['qty'], 2) }}</span>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Order Summary --}}
            <div class="lg:w-72 flex-shrink-0">
                <div class="bg-white rounded-2xl border border-gray-100 p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-5">Order Summary</h2>
                    <div class="space-y-3 text-sm mb-5">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Shipping</span>
                            <span class="text-green-600 font-medium">{{ $total >= 75 ? 'Free' : '$7.99' }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Tax (8%)</span>
                            <span>${{ number_format($total * 0.08, 2) }}</span>
                        </div>
                        <div class="border-t border-gray-100 pt-3 flex justify-between font-bold text-gray-900">
                            <span>Total</span>
                            <span>${{ number_format($total + ($total * 0.08) + ($total >= 75 ? 0 : 7.99), 2) }}</span>
                        </div>
                    </div>
                    <button class="w-full bg-gray-900 hover:bg-brand-600 text-white font-semibold py-3.5 rounded-xl transition-all duration-200 mb-3">Checkout</button>
                    <a href="{{ route('shop') }}" class="block text-center text-sm text-gray-500 hover:text-gray-700 transition-colors">Continue Shopping</a>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
